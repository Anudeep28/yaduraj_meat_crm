<x-filament-panels::page>
    @if (! $code)
        <div class="emsp-card emsp-label-empty">
            <span class="emsp-label-empty__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    <path d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                </svg>
            </span>
            <div class="emsp-label-empty__body">
                <h2 class="emsp-label-empty__title">No label code provided</h2>
                <p class="emsp-label-empty__text">Open a label from an animal lot, cut batch, or manufacturing batch record to preview and print its QR label.</p>
                @if ($indexUrl)
                    <a href="{{ $indexUrl }}" class="emsp-btn emsp-btn-light">Browse {{ $indexLabel }}</a>
                @endif
            </div>
        </div>
    @elseif (! $recordFound)
        <div class="emsp-card emsp-label-empty">
            <span class="emsp-label-empty__icon emsp-label-empty__icon--warn" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </span>
            <div class="emsp-label-empty__body">
                <h2 class="emsp-label-empty__title">No {{ $label }} found for code “{{ $code }}”</h2>
                <p class="emsp-label-empty__text">This code is not on any {{ strtolower($label) }} record, so there is nothing to print. Check the code, or reopen the label from the record so the link carries the right code and type.</p>
                @if ($indexUrl)
                    <a href="{{ $indexUrl }}" class="emsp-btn emsp-btn-light">Browse {{ $indexLabel }}</a>
                @endif
            </div>
        </div>
    @else
        <div
            class="emsp-label-page"
            data-format="{{ $printFormat }}"
            x-data="{
                format: '{{ $printFormat }}',
                syncUrl() {
                    const url = new URL(window.location.href);

                    if (this.format === 'a4') {
                        url.searchParams.set('format', 'a4');
                    } else {
                        url.searchParams.delete('format');
                    }

                    window.history.replaceState(window.history.state, '', url);
                },
            }"
            x-bind:data-format="format"
        >
            {{-- Screen-only controls: .emsp-no-print hides this whole block when printing. --}}
            <section class="emsp-label-toolbar emsp-no-print" aria-label="Label print settings">
                <div class="emsp-label-toolbar__intro">
                    <div class="emsp-label-toolbar__eyebrow">{{ $label }}</div>
                    <div class="emsp-label-toolbar__code">{{ $code }}</div>
                    @if ($itemName)
                        <div class="emsp-label-toolbar__item">{{ $itemName }}</div>
                    @endif
                    <p class="emsp-label-toolbar__note">Scanning the QR or entering the code in Trace opens the full journey.</p>
                </div>

                <div class="emsp-label-controls">
                    <fieldset class="emsp-label-formats">
                        <legend class="emsp-label-formats__legend">Print format</legend>
                        <div class="emsp-label-formats__grid">
                            <label class="emsp-label-format">
                                <input
                                    type="radio"
                                    class="emsp-label-format__input"
                                    name="emsp-label-format"
                                    value="thermal"
                                    x-on:change="format = $event.target.value; syncUrl()"
                                    @checked($printFormat === 'thermal')
                                />
                                <span class="emsp-label-format__card">
                                    <span class="emsp-label-format__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="7" width="18" height="10" rx="2" />
                                            <path d="M7 10.25h4.5M7 13.75h7.5" />
                                        </svg>
                                    </span>
                                    <span class="emsp-label-format__copy">
                                        <span class="emsp-label-format__title">50 × 30 mm</span>
                                        <span class="emsp-label-format__desc">Thermal roll · 1 sticker</span>
                                    </span>
                                    <span class="emsp-label-format__check" aria-hidden="true"></span>
                                </span>
                            </label>

                            <label class="emsp-label-format">
                                <input
                                    type="radio"
                                    class="emsp-label-format__input"
                                    name="emsp-label-format"
                                    value="a4"
                                    x-on:change="format = $event.target.value; syncUrl()"
                                    @checked($printFormat === 'a4')
                                />
                                <span class="emsp-label-format__card">
                                    <span class="emsp-label-format__icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="4" y="3" width="16" height="18" rx="2" />
                                            <path d="M4 9h16M4 15h16M12 3v18" />
                                        </svg>
                                    </span>
                                    <span class="emsp-label-format__copy">
                                        <span class="emsp-label-format__title">A4 sheet</span>
                                        <span class="emsp-label-format__desc">{{ $copies }} labels · 2 × 5 with cut guides</span>
                                    </span>
                                    <span class="emsp-label-format__check" aria-hidden="true"></span>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <button
                        type="button"
                        class="emsp-btn emsp-label-print"
                        onclick="window.print()"
                        data-emsp-tip="Prints only the label area. In the print dialog use 100% scale, margins None, and turn headers &amp; footers off."
                    >
                        <svg class="emsp-label-print__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                        </svg>
                        Print labels
                    </button>
                </div>

                <p class="emsp-label-toolbar__status" aria-live="polite">
                    <span
                        class="emsp-label-toolbar__mode"
                        x-text="format === 'a4' ? 'A4 sheet — {{ $copies }} labels per page, cut along the dashed guides' : '50 × 30 mm thermal — one sticker with a dashed cut outline'"
                    >{{ $printFormat === 'a4' ? 'A4 sheet — '.$copies.' labels per page, cut along the dashed guides' : '50 × 30 mm thermal — one sticker with a dashed cut outline' }}</span>
                    <span class="emsp-label-toolbar__hint">Print at 100% scale, margins None, headers &amp; footers off.</span>
                </p>
            </section>

            {{-- The same label is rendered once for thermal and 10× for A4; CSS
                 shows the right mode from [data-format] so both screen and print
                 stay in sync and changing format never reloads the record. --}}
            <div class="emsp-label-stage">
                <div class="emsp-label-sheet">
                    <div class="emsp-label-sheet__head">
                        <span class="emsp-label-sheet__title">English Meat Shop <span>· QR label sheet</span></span>
                        <span class="emsp-label-sheet__meta">{{ $code }} · {{ $copies }} labels · 50 × 30 mm</span>
                    </div>

                    <div class="emsp-label-deck">
                        @for ($copy = 1; $copy <= $copies; $copy++)
                            <div class="emsp-label-cell">
                                <article class="emsp-label" aria-label="QR label for {{ $code }} ({{ $label }})">
                                    <header class="emsp-label__top">
                                        <span class="emsp-label__brand">
                                            <img
                                                class="emsp-label__logo"
                                                src="{{ asset('images/logo.png') }}"
                                                alt=""
                                                width="390"
                                                height="384"
                                                decoding="async"
                                            />
                                            <span class="emsp-label__lockup">
                                                <span class="emsp-label__wordmark">English Meat Shop</span>
                                                <span class="emsp-label__tagline">Fresh &amp; traceable</span>
                                            </span>
                                        </span>
                                        <span class="emsp-label__kind">{{ $kind }}</span>
                                    </header>

                                    <div class="emsp-label__main">
                                        <figure class="emsp-label__qr">
                                            <img
                                                class="emsp-label__qr-img"
                                                src="{{ $qr }}"
                                                alt="QR code for {{ $code }}"
                                                decoding="async"
                                            />
                                            <figcaption>Scan to trace</figcaption>
                                        </figure>

                                        <div class="emsp-label__info">
                                            <div class="emsp-label__code">{{ $code }}</div>
                                            <div class="emsp-label__item">{{ $itemName ?: $label }}</div>

                                            @if ($metaLines !== [])
                                                <div class="emsp-label__meta">
                                                    @foreach ($metaLines as $line)
                                                        <div class="emsp-label__meta-line">{{ $line }}</div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if ($expiry)
                                                <div class="emsp-label__expiry">
                                                    <span class="emsp-label__expiry-label">Expiry</span>
                                                    <span @class(['emsp-label__expiry-date', 'emsp-label__expiry-date--past' => $expired])>{{ \Carbon\Carbon::parse($expiry)->format('d M Y') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            </div>
                        @endfor
                    </div>

                    <div class="emsp-label-sheet__foot">
                        <span class="emsp-label-sheet__cut">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M7.848 8.25l1.536.887M7.848 8.25a3 3 0 1 1-5.196-3 3 3 0 0 1 5.196 3zm1.536.887a2.165 2.165 0 0 1 1.083 1.839c.005.351.054.695.14 1.024M9.384 9.137l2.077 1.199M7.848 15.75l1.536-.887m-1.536.887a3 3 0 1 1-5.196 3 3 3 0 0 1 5.196-3zm1.536-.887a2.165 2.165 0 0 0 1.083-1.838c.005-.352.054-.695.14-1.025m-1.223 2.863l2.077-1.199m0-3.328a4.323 4.323 0 0 1 2.068-1.379l5.325-1.628a4.5 4.5 0 0 1 2.48-.044l.803.215-7.794 4.5m-2.882-1.664A4.331 4.331 0 0 0 10.607 12m3.736 0l7.794 4.5-.802.215a4.5 4.5 0 0 1-2.48-.043l-5.326-1.629a4.324 4.324 0 0 1-2.068-1.379M14.343 12l-2.882 1.664" />
                            </svg>
                            Cut along the dashed outlines
                        </span>
                        <span>A4 · print at 100%</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-filament-panels::page>
