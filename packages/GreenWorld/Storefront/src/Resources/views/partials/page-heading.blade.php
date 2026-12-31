<div class="page-heading{{ ! empty($about) ? ' about-page-heading' : '' }}" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2>{{ $title }}</h2>
                    @if (! empty($subtitle))
                        <span class="gw-page-heading-text">{{ $subtitle }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
