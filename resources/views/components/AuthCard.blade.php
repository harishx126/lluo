   <div class="auth-overlay" id="authOverlay" 
    x-transition:enter="fade-in"
    x-transition:leave="fade-out"
    @click.self="$dispatch('close-auth')"
>
    <div class="auth-card auth-fade-in-top">
        <span class="auth-close" @click="$dispatch('close-auth')">&times;</span>
        <div class="auth-card-header">Authentication Required</div>
        <div class="auth-card-body">
            <p>To continue using this feature, please sign in to your account.</p>
            <a href="{{ route('sign-in') }}" class="auth-btn">Proceed to Sign In</a>
        </div>
    </div>
</div>
    

