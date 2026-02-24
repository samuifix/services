@extends('backend.admin-master')
@section('style')
<x-media.css/>
@endsection
@section('site-title')
    {{__('SEO by Page')}}
@endsection
@section('content')
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-12 mt-5">
               <x-msg.success/>
               <x-msg.error/>
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title">{{__('SEO by Page')}}</h4>
                        <p class="text-muted">{{__('Set meta title, description and image per page. Used by the Next.js frontend and search engines.')}}</p>

                        <ul class="nav nav-tabs mb-4" role="tablist">
                            @foreach($page_keys as $key)
                                <li class="nav-item">
                                    <a class="nav-link {{ $current_key === $key ? 'active' : '' }}" href="{{ route('admin.general.seo.pages', ['page_key' => $key]) }}">{{ ucfirst($key) }}</a>
                                </li>
                            @endforeach
                        </ul>

                        <form action="{{ route('admin.general.seo.pages') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="page_key" value="{{ $current_key }}">

                            <div class="form-group">
                                <label for="meta_title">{{__('Meta Title')}}</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', optional($item)->meta_title ?? '') }}" id="meta_title" maxlength="191">
                            </div>
                            <div class="form-group">
                                <label for="meta_description">{{__('Meta Description')}}</label>
                                <textarea name="meta_description" class="form-control" id="meta_description" rows="3">{{ old('meta_description', optional($item)->meta_description ?? '') }}</textarea>
                            </div>
                            <div class="form-group">
                                <label for="meta_keywords">{{__('Meta Keywords')}} <small class="text-muted">({{__('optional')}})</small></label>
                                <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', optional($item)->meta_keywords ?? '') }}" id="meta_keywords" maxlength="191">
                            </div>
                            <div class="form-group">
                                <label for="og_image">{{__('OG Image')}} <small class="text-muted">({{__('for social sharing')}})</small></label>
                                <div class="media-upload-btn-wrapper">
                                    <div class="img-wrap">
                                        @php
                                            $og_img = optional($item)->og_image ? get_attachment_image_by_id($item->og_image, null, true) : null;
                                            $btn_label = $og_img ? __('Change Image') : __('Upload Image');
                                        @endphp
                                        @if (!empty($og_img) && !empty($og_img['img_url']))
                                            <div class="attachment-preview">
                                                <div class="thumbnail">
                                                    <div class="centered">
                                                        <img class="avatar user-thumb" src="{{ $og_img['img_url'] }}" alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <input type="hidden" id="og_image" name="og_image" value="{{ old('og_image', optional($item)->og_image ?? '') }}">
                                    <button type="button" class="btn btn-info media_upload_form_btn" data-btntitle="{{__('Select Image')}}" data-modaltitle="{{__('Upload Image')}}" data-toggle="modal" data-target="#media_upload_modal">
                                        {{ __($btn_label) }}
                                    </button>
                                </div>
                                <small class="form-text text-muted">{{__('Recommended: 1200x630px for social sharing')}}</small>
                            </div>
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="checkbox" name="noindex" value="1" class="form-check-input" id="noindex" {{ old('noindex', optional($item)->noindex ?? false) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="noindex">{{__('No index (hide from search engines)')}}</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-4 pr-4 pl-4">{{__('Update Changes')}}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <x-media.markup/>
@endsection
@section('script')
<x-media.js/>
@endsection
