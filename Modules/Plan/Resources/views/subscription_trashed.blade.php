@extends('adminmodule::layouts.master')

@section('title', translate('deleted_subscription_list'))

@section('content')

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <h2 class="fs-22 mt-4 text-capitalize mb-3">{{ translate('deleted_subscription_list') }}</h2>
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-end my-3 gap-3">
                        <div class="d-flex gap-2">
                            <span class="text-muted">{{ translate('total_subscription') }} : </span>
                            <span class="text-primary fs-16 fw-bold">{{ $subscriptions->total() }}</span>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="driver_all" role="tabpanel">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-top d-flex flex-wrap gap-10 justify-content-between">
                                        <form action="javascript:;" method="GET"
                                              class="search-form search-form_style-two">
                                            <div class="input-group search-form__input_group">
                                                <span class="search-form__icon">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                                <input type="search" name="search"
                                                       value="{{ request()->get('search') }}"
                                                       id="search" class="theme-input-style search-form__input"
                                                       placeholder="{{ translate('search_here_by_name') }}">
                                            </div>
                                            <button type="submit" class="btn btn-primary search-submit"
                                                    data-url="{{ url()->full() }}">{{ translate('search') }}</button>
                                        </form>

                                    </div>

                                    <div class="table-responsive mt-3">
                                        <table class="table table-borderless align-middle table-hover">
                                            <thead class="table-light align-middle text-capitalize">
                                                <tr>
                                                    <th>{{ translate('SL') }}</th>
                                                    <th class="name">{{ translate('label ') }}</th>
                                                    <th class="contact-info">{{ translate('description') }}</th>
                                                    <th class="profile-status">{{ translate('name') }}</th>
                                                    <th class="level">{{ translate('price') }}</th>
                                                    <th class="total-trip">{{ translate('duration') }}</th>
                                                    <th class="earning">{{ translate('free_trial') }}</th>
                                                    <th class="text-center action">{{ translate('action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($subscriptions as $key => $subscription)
                                                    <tr id="hide-row-{{ $subscription->id }}">
                                                        <td>{{ $key + $subscription->firstItem() }}</td>
                                                        <td class="name">
                                                             {{ $subscription?->label }}
                                                        </td>
                                                        <td class="contact-info">
                                                            <div class="title-color"><a
                                                                    href="tel:{{ $subscription->description }}">{{ $subscription->description }}</a>
                                                            </div>
                                                            
                                                        </td>
                                                         
                                                        @php($count = 0)
                                                        @if (!is_null($subscription?->price))
                                                            @php($count++)
                                                        @endif
                                                        @if (!is_null($subscription?->duration))
                                                            @php($count++)
                                                        @endif
                                                        @if (!is_null($subscription->free_trial))
                                                            @php($count++)
                                                        @endif
                                                        
                                                       

                                                        
                                                        <td class="level">{{ $subscription->name }}</td>
                                                       <td class="contact-info">
                                                            <div class="title-color"><a
                                                                    href="tel:{{ $subscription?->price }}">{{ $subscription?->price }}</a>
                                                            </div>
                                                            
                                                        </td>
                                                        <td class="contact-info">
                                                            <div class="title-color"><a
                                                                    href="tel:{{ $subscription?->duration }}">{{ $subscription?->duration.'  '.'Day' }}</a>
                                                            </div>
                                                            
                                                        </td>
                                                        <td class="contact-info">
                                                            <div class="title-color"><a
                                                                    href="tel:{{ $subscription?->free_trial }}">{{ $subscription?->free_trial.'  '.'Day' }}</a>
                                                            </div>
                                                            
                                                        </td>
                                                        <td class="action">
                                                            <div
                                                                class="d-flex justify-content-center gap-2 align-items-center">
                                                                <button
                                                                    data-bs-toggle="tooltip" data-bs-title="{{ translate('restore_subscription') }}"
                                                                    data-route="{{ route('module.plan.subscription.restore', ['subscription' => $subscription->id]) }}"
                                                                    data-message="{{ translate('Want_to_recover_this_driver?_') . translate('if_yes,_this_subscription_will_be_available_again_in_the_subscription_List') }}"
                                                                    class="btn btn-outline-primary btn-action restore-data">
                                                                    <i class="bi bi-arrow-repeat"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="14">
                                                            <div class="d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                                                                <img src="{{ asset('public/assets/admin-module/img/empty-icons/no-data-found.svg') }}" alt="" width="100">
                                                                <p class="text-center">{{translate('no_data_available')}}</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div
                                        class="table-bottom d-flex flex-column flex-sm-row justify-content-sm-between align-items-center gap-2">
                                        <p class="mb-0"></p>

                                        <div
                                            class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-end gap-3 gap-sm-4">
                                            <div class="d-flex align-items-center gap-1">
                                            </div>
                                            {!! $subscriptions->links() !!}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->

@endsection
