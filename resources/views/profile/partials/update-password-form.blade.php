<p class="text-muted mb-3">Ensure your account is using a long, random password to stay secure.</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="form-group">
        <label for="update_password_current_password">Current Password</label>
        <input type="password" id="update_password_current_password" name="current_password" class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif" autocomplete="current-password">
        @if($errors->updatePassword->has('current_password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
        @endif
    </div>

    <div class="form-group">
        <label for="update_password_password">New Password</label>
        <input type="password" id="update_password_password" name="password" class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif" autocomplete="new-password">
        @if($errors->updatePassword->has('password'))
            <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
        @endif
    </div>

    <div class="form-group">
        <label for="update_password_password_confirmation">Confirm Password</label>
        <input type="password" id="update_password_password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
    </div>

    <button type="submit" class="btn btn-warning"><i class="fas fa-key mr-1"></i> Update Password</button>

    @if (session('status') === 'password-updated')
        <span class="text-success ml-2"><i class="fas fa-check mr-1"></i> Saved.</span>
    @endif
</form>
