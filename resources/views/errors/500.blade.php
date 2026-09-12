@extends('errors.layout')

@section('title', 'System Incident (500)')
@section('code', '500')
@section('badge', 'Internal Alert')
@section('headline', 'An Unexpected Incident Occurred')
@section('description', isset($message) && !str_contains($message, '/') && !str_contains($message, '\\') && !str_contains($message, 'SQL') && !str_contains($message, 'PDO') ? $message : 'Our engineering systems encountered an anomaly while processing your transaction. The incident details have been logged for administrative investigation.')
