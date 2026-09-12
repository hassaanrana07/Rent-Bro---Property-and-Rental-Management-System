@extends('errors.layout')

@section('title', 'Session Expired (419)')
@section('code', '419')
@section('badge', 'Session Timeout')
@section('headline', 'Security Token Expired')
@section('description', 'Your active security validation token has expired due to browser inactivity. Please reload the previous page to renew your session token.')
