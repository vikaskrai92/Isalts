<div id="product_review">
    <div class="row mb-3">
        <div class="col-12">
            <div class="card border-0 box-shadow">
                <form action="{{ URL::to('admin/review-settings/update') }}" method="post">
                    @csrf
                    <div class="d-flex align-items-center rounded-top card-header p-3 bg-secondary">
                        <h5 class="col-md-6">
                            {{ trans('labels.review_settings') }}</h5>
                        <div class="col-md-6 d-flex justify-content-end align-items-center">
                            <input id="review_approved_status-switch" type="checkbox" class="checkbox-switch"
                                name="review_approved_status" value="1"
                                {{ $getsettings->review_approved_status == 1 ? 'checked' : '' }}>
                            <label for="review_approved_status-switch" class="switch">
                                <span
                                    class="{{ session()->get('direction') == 2 ? 'switch__circle-rtl' : 'switch__circle' }}"><span
                                        class="switch__circle-inner"></span></span>
                                <span
                                    class="switch__left {{ session()->get('direction') == 2 ? 'pe-2' : 'ps-2' }}">{{ trans('labels.off') }}</span>
                                <span
                                    class="switch__right {{ session()->get('direction') == 2 ? 'ps-2' : 'pe-2' }}">{{ trans('labels.on') }}</span>
                            </label>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 align-items-center">
                            <div class="col-lg-2 col-md-6">
                                <label class="col-form-label fs-6 fw-600"
                                    for="">{{ trans('labels.auto_approved') }}
                                    :</label>
                            </div>
                            @php $approved_status = explode(',',$getsettings->review_auto_approved); @endphp
                            <div class="col-lg-2 col-md-6 py-2">
                                <label class="cursor-pointer fs-5" for="checkbox5">
                                    <input type="checkbox"
                                        class="{{ session()->get('direction') == 2 ? 'ms-2' : 'me-2' }} checkbox-width"
                                        id="checkbox5" name="review_auto_approved[]" value="5"
                                        {{ in_array('5', $approved_status) == true ? 'checked' : '' }}
                                        {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}>5.0
                                </label>
                            </div>
                            <div class="col-lg-2 col-md-6 py-2">
                                <label class="cursor-pointer fs-5" for="checkbox4">
                                    <input type="checkbox"
                                        class="{{ session()->get('direction') == 2 ? 'ms-2' : 'me-2' }} checkbox-width"
                                        id="checkbox4" name="review_auto_approved[]" value="4"
                                        {{ in_array('4', $approved_status) == true ? 'checked' : '' }}
                                        {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}>4.0
                                </label>
                            </div>
                            <div class="col-lg-2 col-md-6 py-2">
                                <label class="cursor-pointer fs-5" for="checkbox3">
                                    <input type="checkbox"
                                        class="{{ session()->get('direction') == 2 ? 'ms-2' : 'me-2' }} checkbox-width"
                                        id="checkbox3" name="review_auto_approved[]" value="3"
                                        {{ in_array('3', $approved_status) == true ? 'checked' : '' }}
                                        {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}>3.0
                                </label>
                            </div>
                            <div class="col-lg-2 col-md-6 py-2">
                                <label class="cursor-pointer fs-5" for="checkbox2">
                                    <input type="checkbox"
                                        class="{{ session()->get('direction') == 2 ? 'ms-2' : 'me-2' }} checkbox-width"
                                        id="checkbox2" name="review_auto_approved[]" value="2"
                                        {{ in_array('2', $approved_status) == true ? 'checked' : '' }}
                                        {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}>2.0
                                </label>
                            </div>
                            <div class="col-lg-2 col-md-6 py-2">
                                <label class="cursor-pointer fs-5" for="checkbox1">
                                    <input type="checkbox"
                                        class="{{ session()->get('direction') == 2 ? 'ms-2' : 'me-2' }} checkbox-width"
                                        id="checkbox1" name="review_auto_approved[]" value="1"
                                        {{ in_array('1', $approved_status) == true ? 'checked' : '' }}
                                        {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}>1.0
                                </label>
                            </div>
                            @error('review_auto_approved')
                                <span class="text-danger">{{ $message }}</span><br>
                            @enderror
                        </div>
                        <div class="row">
                            <div
                                class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                <button
                                    class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_settings', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                    id="review_setting_update_btn"
                                    {{ $getsettings->review_approved_status != 1 ? 'disabled' : '' }}
                                    @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" name="review_setting_update" value="1" @endif>{{ trans('labels.save') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
