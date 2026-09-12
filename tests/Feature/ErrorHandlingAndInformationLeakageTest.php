<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorHandlingAndInformationLeakageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Register testing simulation routes for error inspection
        Route::get('/_test/query-error', function () {
            DB::select('SELECT * FROM non_existent_table_classified_data_12345');
        });

        Route::get('/api/_test/query-error', function () {
            DB::select('SELECT * FROM non_existent_table_classified_data_12345');
        });

        Route::get('/_test/runtime-exception', function () {
            throw new \RuntimeException('Internal system core failure at /var/www/secret/Kernel.php');
        });

        Route::get('/api/_test/runtime-exception', function () {
            throw new \RuntimeException('Internal system core failure at /var/www/secret/Kernel.php');
        });
    }

    public function test_database_query_error_on_web_does_not_leak_sql_or_file_paths(): void
    {
        $response = $this->get('/_test/query-error');

        $response->assertStatus(500);

        // Verify branded 500 error page renders
        $response->assertSee('500');
        $response->assertSee('An Unexpected Incident Occurred');
        $response->assertSee('RENT');

        // Verify zero leakage of SQL query, table names, or PDO error details
        $response->assertDontSee('non_existent_table_classified_data_12345');
        $response->assertDontSee('SELECT * FROM');
        $response->assertDontSee('SQLSTATE');
        $response->assertDontSee('database.sqlite');
        $response->assertDontSee('Stack trace');
    }

    public function test_database_query_error_on_json_endpoint_returns_safe_generic_message(): void
    {
        $response = $this->getJson('/api/_test/query-error');

        $response->assertStatus(500);

        // Verify safe JSON structure
        $response->assertJsonStructure(['message']);
        $response->assertJson([
            'message' => 'A database error occurred while processing your request. Please try again later.',
        ]);

        // Verify no sensitive keys leaked in JSON
        $data = $response->json();
        $this->assertArrayNotHasKey('file', $data);
        $this->assertArrayNotHasKey('line', $data);
        $this->assertArrayNotHasKey('trace', $data);
        $this->assertArrayNotHasKey('exception', $data);
        $this->assertArrayNotHasKey('sql', $data);
        $this->assertStringNotContainsString('non_existent_table_classified_data_12345', $response->getContent());
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());
    }

    public function test_runtime_exception_on_web_does_not_leak_paths_or_stack_trace(): void
    {
        $response = $this->get('/_test/runtime-exception');

        $response->assertStatus(500);

        // Verify branded error page
        $response->assertSee('500');
        $response->assertSee('An Unexpected Incident Occurred');

        // Verify sensitive message and path are not leaked
        $response->assertDontSee('/var/www/secret/Kernel.php');
        $response->assertDontSee('Stack trace');
        $response->assertDontSee('Internal system core failure');
    }

    public function test_runtime_exception_on_json_endpoint_does_not_leak_traces(): void
    {
        $response = $this->getJson('/api/_test/runtime-exception');

        $response->assertStatus(500);
        $response->assertJsonStructure(['message']);

        $data = $response->json();
        $this->assertArrayNotHasKey('file', $data);
        $this->assertArrayNotHasKey('line', $data);
        $this->assertArrayNotHasKey('trace', $data);
        $this->assertStringNotContainsString('/var/www/secret/Kernel.php', $response->getContent());
    }

    public function test_custom_404_error_page_renders_with_proper_branding(): void
    {
        $response = $this->get('/definitely-non-existent-route-for-testing-404');

        $response->assertStatus(404);
        $response->assertSee('404');
        $response->assertSee('Requested Resource Not Found');
        $response->assertSee('Return to Previous Page');
        $response->assertDontSee('Stack trace');
    }

    public function test_custom_403_error_page_renders(): void
    {
        Route::get('/_test/forbidden', fn () => abort(403, 'Forbidden action test'));

        $response = $this->get('/_test/forbidden');

        $response->assertStatus(403);
        $response->assertSee('403');
        $response->assertSee('Privileged Access Required');
    }

    public function test_custom_419_error_page_renders(): void
    {
        Route::get('/_test/csrf-mismatch', fn () => abort(419, 'Session timeout'));

        $response = $this->get('/_test/csrf-mismatch');

        $response->assertStatus(419);
        $response->assertSee('419');
        $response->assertSee('Security Token Expired');
    }

    public function test_custom_429_error_page_renders(): void
    {
        Route::get('/_test/too-many-requests', fn () => abort(429, 'Rate limited'));

        $response = $this->get('/_test/too-many-requests');

        $response->assertStatus(429);
        $response->assertSee('429');
        $response->assertSee('Too Many Transmission Requests');
    }

    public function test_server_logs_record_full_database_error_details(): void
    {
        $logged = false;
        Log::shouldReceive('error')
            ->atLeast()->once()
            ->withArgs(function ($message, $context = []) use (&$logged) {
                if (str_contains($message, 'Database Query Error') || (isset($context['sql']) && str_contains($context['sql'], 'classified_data'))) {
                    $logged = true;
                }

                return true;
            });

        // Also allow other standard log calls if any occur
        Log::shouldReceive('info')->zeroOrMoreTimes();
        Log::shouldReceive('warning')->zeroOrMoreTimes();

        $this->get('/_test/query-error');

        $this->assertTrue($logged, 'Server logger did not record the full database query failure details.');
    }
}
