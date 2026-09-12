@extends('errors.layout')

@section('title', 'Rate Limit Exceeded (429)')
@section('code', '429')
@section('badge', 'Rate Throttling')
@section('headline', 'Too Many Transmission Requests')
@section('description', 'Our defense systems detected excessive requests from this network origin. Please wait momentarily before submitting additional requests.')
