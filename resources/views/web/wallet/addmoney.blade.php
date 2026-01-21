@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.add_money') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="text-dark" href="{{ route('home') }}">{{ trans('labels.home') }}</a>
                        </li>
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active"
                            aria-current="page">{{ trans('labels.add_money') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section>
        <div class="container mb-5">
            <div class="row">
                <div class="col-lg-3">
                    @include('web.layout.usersidebar')
                </div>
                <div class="col-lg-9">
                    <div class="user-content-wrapper">
                        <div class="row">
                            <div>
                                <p class="title pb-2 border-bottom">{{ trans('labels.add_money') }}</p>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="form-group">
                                <label for="" class="form-label">{{ trans('labels.amount') }}</label>
                                <div class="input-group gap-2 border-bottom mb-3 pb-3">
                                    <span class="input-group-text rounded px-4">{{ @helper::appdata()->currency }}</span>
                                    <input type="text" class="form-control rounded" name="amount" id="amount"
                                        placeholder="{{ trans('messages.amount_required') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-between align-items-center">
                            <div class="col-xl-6 col-12">
                                <p class="mb-0">{{ trans('labels.notes') }} :</p>
                                <ul>
                                    <li class="text-muted">
                                        <i class="fa-regular fa-circle-check mx-2 text-success"></i>
                                        {{ trans('labels.wallet_add_note_1') }}
                                    </li>
                                    <li class="text-muted">
                                        <i class="fa-regular fa-circle-check mx-2 text-success"></i>
                                        {{ trans('labels.wallet_add_note_2') }}
                                    </li>
                                </ul>
                            </div>
                            <div class="col-xl-6 col-12">
                                @include('web.sevirce-trusted')
                            </div>
                        </div>
                        <div class="payment-option mb-3">
                            @include('web.paymentmethodsview')
                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <div class="col-md-auto col-12">
                                <button
                                    class="btn btn-primary px-4 d-flex gap-3 justify-content-center align-items-center add_wallet"
                                    onclick="addmoney()">{{ trans('labels.proceed_to_pay') }}
                                    <div class="loader d-none add_wallet_loader"></div>
                                </button>
                            </div>
                        </div>
                        <input type="hidden" name="walleturl" id="walleturl" value="{{ URL::to('/wallet/recharge') }}">
                        <input type="hidden" name="successurl" id="successurl" value="{{ URL::to('/wallet') }}">
                        <input type="hidden" name="user_name" id="user_name" value="{{ Auth::user()->name }}">
                        <input type="hidden" name="user_email" id="user_email" value="{{ Auth::user()->email }}">
                        <input type="hidden" name="user_mobile" id="user_mobile" value="{{ Auth::user()->mobile }}">

                        <input type="hidden" name="addsuccessurl" id="addsuccessurl"
                            value="{{ URL::to('/addwalletsuccess') }}">
                        <input type="hidden" name="addfailurl" id="addfailurl" value="{{ URL::to('/addfail') }}">

                        <input type="hidden" name="myfatoorahurl" id="myfatoorahurl" value="{{ URL::to('myfatoorah') }}">
                        <input type="hidden" name="mercadopagourl" id="mercadopagourl"
                            value="{{ URL::to('mercadorequest') }}">
                        <input type="hidden" name="paypalurl" id="paypalurl" value="{{ URL::to('paypal') }}">
                        <input type="hidden" name="toyyibpayurl" id="toyyibpayurl" value="{{ URL::to('toyyibpay') }}">
                        <input type="hidden" name="paytaburl" id="paytaburl" value="{{ URL::to('paytab') }}">
                        <input type="hidden" name="phonepeurl" id="phonepeurl" value="{{ URL::to('phonepe') }}">
                        <input type="hidden" name="mollieurl" id="mollieurl" value="{{ URL::to('mollie') }}">
                        <input type="hidden" name="khaltiurl" id="khaltiurl" value="{{ URL::to('khalti') }}">
                        <input type="hidden" name="xenditurl" id="xenditurl" value="{{ URL::to('/xendit') }}">

                        <input type="hidden" value="{{ trans('messages.payment_selection_required') }}"
                            name="payment_type_message" id="payment_type_message">
                        <input type="hidden" value="{{ trans('messages.amount_required') }}" name="amount_message"
                            id="amount_message">
                        <form action="{{ URL::to('paypal') }}" method="post" class="d-none">
                            {{ csrf_field() }}
                            <input type="hidden" name="return" value="2">
                            <input type="submit" class="callpaypal" name="submit">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="https://checkout.stripe.com/v2/checkout.js"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://checkout.flutterwave.com/v3.js"></script>
    <script src="https://js.paystack.co/v1/inline.js"></script>
    <script src="{{ url(env('ASSETSPATHURL') . 'web-assets/js/custom/wallet.js') }}"></script>
@endsection
