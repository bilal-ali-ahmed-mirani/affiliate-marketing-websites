@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4">
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                style="6" 
                link="{{ route('admin.store.index') }}" 
                icon="las la-store" 
                title="Total Stores" 
                value="{{ $totalStores }}" 
                bg="primary" 
            />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                style="6" 
                link="{{ route('admin.coupon.index') }}" 
                icon="las la-ticket-alt" 
                title="Total Coupons" 
                value="{{ $totalCoupons }}" 
                bg="success" 
            />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                style="6" 
                link="{{ route('admin.category.index') }}" 
                icon="las la-list-ul" 
                title="Total Categories" 
                value="{{ $totalCategories }}" 
                bg="info" 
            />
        </div>
        <div class="col-xxl-3 col-sm-6">
            <x-widget 
                style="6" 
                link="{{ route('admin.subscriber.index') }}" 
                icon="las la-thumbs-up" 
                title="Total Subscribers" 
                value="{{ $totalSubscribers }}" 
                bg="warning" 
            />
        </div>
    </div>
@endsection