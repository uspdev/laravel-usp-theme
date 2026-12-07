@section('skin_login_bar')

<div class="fflch-login-bar">
    <div class="fflch-login-bar-start">
        <!-- Vamos colocar o menu nesta posição -->
    </div>

    <div class="fflch-login-bar-end">
        @auth
            @php
                $fflchUserName = trim((string) (Auth::user()->name ?? ''));
                $fflchUserEmail = trim((string) (Auth::user()->email ?? ''));
                $fflchNameParts = preg_split('/\s+/u', $fflchUserName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
                $fflchInitials = mb_strtoupper(
                    mb_substr($fflchNameParts[0] ?? '', 0, 1) .
                    (count($fflchNameParts) > 1 ? mb_substr(end($fflchNameParts), 0, 1) : '')
                );
            @endphp
            <div class="fflch-user" title="{{ $fflchUserName }}{{ $fflchUserEmail ? ' - ' . $fflchUserEmail : '' }}">
                <span class="fflch-user-avatar" aria-hidden="true">
                    @if ($fflchInitials !== '')
                        {{ $fflchInitials }}
                    @else
                        <i class="fas fa-user"></i>
                    @endif
                </span>
                <span class="fflch-user-info">
                    <span class="fflch-user-name">{{ $fflchUserName }}</span>
                    @if ($fflchUserEmail !== '')
                        <span class="fflch-user-email">{{ $fflchUserEmail }}</span>
                    @endif
                </span>
            </div>
            @include('laravel-usp-theme::partials.login_bar.logout_link')
        @else
            <span class="fflch-guest"><i class="fas fa-user-circle"></i> Não autenticado</span>
            @include('laravel-usp-theme::partials.login_bar.login_link')
        @endauth
    </div>
</div>
@endsection
