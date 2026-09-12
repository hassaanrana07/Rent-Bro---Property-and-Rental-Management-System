@extends('layouts.admin')

@section('title', 'Inquiries Management')
@section('header', 'Consolidated Inquiries & Messages')

@section('content')
    <div class="admin-card">
        <div style="padding: 24px 30px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
            <div>
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Centralized Client Inquiries</h3>
                <p style="margin: 3px 0 0 0; font-size: 12.5px; color: var(--text-muted);">Unified repository for property leads, contact messages, and private client consultations</p>
            </div>
            <span class="badge badge-primary" style="font-size: 12px; padding: 6px 14px;">{{ $inquiries->total() }} Total Requests</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Prospect Details</th>
                        <th>Origin / Property</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Received Date</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                        @php
                            $isProperty = !empty($inquiry->property_id) && $inquiry->property;
                        @endphp
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 36px; height: 36px; border-radius: 50%; background: rgba(244,196,48,0.12); border: 1px solid rgba(244,196,48,0.3); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; color: var(--primary);">
                                        {{ strtoupper(substr($inquiry->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-weight: 700; color: var(--text-primary);">{{ $inquiry->name }}</div>
                                        <div style="font-size: 12px; color: var(--text-muted);">{{ $inquiry->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($isProperty)
                                    <div style="font-weight: 600; color: var(--text-primary);">{{ $inquiry->property->name }}</div>
                                    <div style="font-size: 11.5px; color: var(--primary);">{{ $inquiry->property->city }} &bull; {{ $inquiry->property->formatted_price }}</div>
                                @else
                                    <span class="badge badge-info" style="font-size: 11px;">Direct Contact Form</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size: 13px; color: var(--text-primary);">{{ $inquiry->phone ?: 'Not provided' }}</span>
                            </td>
                            <td>
                                @if($inquiry->status == 'new')
                                    <span class="badge badge-danger">New</span>
                                @elseif($inquiry->status == 'contacted')
                                    <span class="badge badge-info">Contacted</span>
                                @elseif($inquiry->status == 'in_progress')
                                    <span class="badge badge-warning">In Progress</span>
                                @elseif($inquiry->status == 'resolved')
                                    <span class="badge badge-success">Resolved</span>
                                @else
                                    <span class="badge badge-secondary">Closed</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 13px; color: var(--text-primary);">{{ $inquiry->created_at->format('M d, Y') }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $inquiry->created_at->diffForHumans() }}</div>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 8px; justify-content: flex-end; align-items: center;">
                                    <!-- Quick Modal View Button -->
                                    <button type="button" class="btn-action" title="View Full Inquiry Details" onclick="openInquiryModal({{ json_encode([
                                        'id' => $inquiry->id,
                                        'name' => $inquiry->name,
                                        'email' => $inquiry->email,
                                        'phone' => $inquiry->phone ?: 'None',
                                        'property_name' => $isProperty ? $inquiry->property->name : 'Direct Contact Form Message',
                                        'property_loc' => $isProperty ? ($inquiry->property->locality ? $inquiry->property->locality . ', ' : '') . $inquiry->property->city : 'General Inquiry',
                                        'property_price' => $isProperty ? $inquiry->property->formatted_price : 'N/A',
                                        'property_url' => $isProperty ? route('properties.show', $inquiry->property->id) : null,
                                        'status' => $inquiry->status,
                                        'date' => $inquiry->created_at->format('F d, Y \a\t h:i A'),
                                        'message' => $inquiry->message,
                                        'update_url' => route('admin.inquiries.update_status', $inquiry->id)
                                    ]) }})" style="color: var(--primary); background: rgba(244,196,48,0.12);">
                                        <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                                    </button>

                                    <!-- Status Dropdown -->
                                    <form action="{{ route('admin.inquiries.update_status', $inquiry->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" onchange="this.form.submit()"
                                            style="padding: 6px 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--card-bg); color: var(--text-primary); font-size: 12px; cursor: pointer;">
                                            <option value="new" {{ $inquiry->status == 'new' ? 'selected' : '' }}>New</option>
                                            <option value="contacted" {{ $inquiry->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                            <option value="in_progress" {{ $inquiry->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="resolved" {{ $inquiry->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                            <option value="closed" {{ $inquiry->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </form>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.inquiries.destroy', $inquiry->id) }}" method="POST"
                                        onsubmit="return confirm('Permanently delete this inquiry record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action" style="background: rgba(239,68,68,0.1); color: #ef4444; border: none; cursor: pointer;" title="Delete Inquiry">
                                            <i data-lucide="trash-2" style="width: 15px; height: 15px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 60px; color: var(--text-muted);">
                                <i data-lucide="message-square" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 12px;"></i>
                                <p>No inquiries found in the system.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($inquiries->hasPages())
            <div style="padding: 20px; border-top: 1px solid var(--border); display: flex; justify-content: center;">
                {{ $inquiries->links('vendor.pagination.custom') }}
            </div>
        @endif
    </div>

    <!-- Inquiry Details Interactive Modal -->
    <div id="inquiryModal" style="display: none; position: fixed; inset: 0; background: rgba(3,5,8,0.85); backdrop-filter: blur(8px); z-index: 2000; align-items: center; justify-content: center; padding: 20px;">
        <div style="background: var(--card-bg); border: 1px solid var(--border); border-radius: 20px; width: 100%; max-width: 650px; box-shadow: 0 25px 60px rgba(0,0,0,0.6); overflow: hidden; animation: slideIn 0.25s ease;">
            
            <!-- Modal Header -->
            <div style="padding: 22px 28px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: var(--text-primary);">Inquiry Details</h3>
                    <span id="modalDate" style="font-size: 12px; color: var(--text-muted);"></span>
                </div>
                <button type="button" onclick="closeInquiryModal()" style="background: none; border: none; cursor: pointer; color: var(--text-muted); padding: 4px;">
                    <i data-lucide="x" style="width: 20px; height: 20px;"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div style="padding: 28px; display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Client Info Card -->
                <div style="background: rgba(255,255,255,0.03); border: 1px solid var(--border); border-radius: 14px; padding: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.05em;">Client Name</div>
                        <div id="modalName" style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin-top: 3px;"></div>
                    </div>
                    <div>
                        <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.05em;">Phone Number</div>
                        <div id="modalPhone" style="font-size: 14px; font-weight: 600; color: var(--primary); margin-top: 3px;"></div>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.05em;">Email Address</div>
                        <div id="modalEmail" style="font-size: 14px; color: var(--text-primary); margin-top: 3px;"></div>
                    </div>
                </div>

                <!-- Attached Property Card -->
                <div style="background: rgba(244,196,48,0.06); border: 1px solid rgba(244,196,48,0.25); border-radius: 14px; padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <div style="font-size: 11px; text-transform: uppercase; color: var(--primary); font-weight: 700; letter-spacing: 0.05em;">Target Property Asset</div>
                            <div id="modalProperty" style="font-size: 16px; font-weight: 700; color: var(--text-primary); margin-top: 4px;"></div>
                            <div id="modalPropertyLoc" style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;"></div>
                        </div>
                        <a id="modalPropertyLink" href="#" target="_blank" class="btn-action" style="font-size: 12px; display: none;">
                            View Estate
                        </a>
                    </div>
                </div>

                <!-- Inquiry Message Content -->
                <div>
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700; letter-spacing: 0.05em; margin-bottom: 8px;">Inquiry Message &amp; Requirements</div>
                    <div id="modalMessage" style="background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: 14px; padding: 18px; font-size: 14px; line-height: 1.7; color: var(--text-primary); white-space: pre-line; max-height: 200px; overflow-y: auto;"></div>
                </div>

            </div>

            <!-- Modal Footer with Status Form -->
            <div style="padding: 18px 28px; border-top: 1px solid var(--border); background: rgba(0,0,0,0.15); display: flex; justify-content: space-between; align-items: center;">
                <form id="modalStatusForm" method="POST" style="display: flex; align-items: center; gap: 10px;">
                    @csrf
                    @method('PUT')
                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">Status:</span>
                    <select name="status" id="modalStatusSelect" onchange="this.form.submit()" style="padding: 7px 14px; border-radius: 8px; border: 1px solid var(--border); background: var(--card-bg); color: var(--text-primary); font-size: 12.5px; cursor: pointer;">
                        <option value="new">New</option>
                        <option value="contacted">Contacted</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="closed">Closed</option>
                    </select>
                </form>

                <button type="button" class="btn-action" onclick="closeInquiryModal()" style="padding: 8px 18px; font-size: 13px;">
                    Close Details
                </button>
            </div>

        </div>
    </div>

    <script>
        function openInquiryModal(data) {
            document.getElementById('modalName').textContent = data.name;
            document.getElementById('modalEmail').textContent = data.email;
            document.getElementById('modalPhone').textContent = data.phone;
            document.getElementById('modalProperty').textContent = data.property_name;
            document.getElementById('modalPropertyLoc').textContent = data.property_loc + (data.property_price !== 'N/A' ? ' • ' + data.property_price : '');
            document.getElementById('modalDate').textContent = 'Received on ' + data.date;
            document.getElementById('modalMessage').textContent = data.message;
            
            const link = document.getElementById('modalPropertyLink');
            if (data.property_url) {
                link.href = data.property_url;
                link.style.display = 'inline-flex';
            } else {
                link.style.display = 'none';
            }

            const form = document.getElementById('modalStatusForm');
            form.action = data.update_url;
            document.getElementById('modalStatusSelect').value = data.status;

            const modal = document.getElementById('inquiryModal');
            modal.style.display = 'flex';
        }

        function closeInquiryModal() {
            document.getElementById('inquiryModal').style.display = 'none';
        }

        // Close when clicking modal backdrop
        document.getElementById('inquiryModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeInquiryModal();
            }
        });
    </script>
@endsection
