<?php
/**
 * Auth modal template part
 *
 * @package WooSingle
 */
?>

<div class="modal auth-modal" id="auth-modal" role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
    <div class="modal__content">
        <button class="modal__close" aria-label="<?php esc_attr_e( 'Close modal', 'woosingle' ); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="modal__body">
            <h2 id="auth-modal-title" class="auth-modal__title"><?php esc_html_e( 'My Account', 'woosingle' ); ?></h2>
            
            <div class="auth-modal__tabs">
                <button class="auth-modal__tab auth-modal__tab--active" data-tab="login">
                    <?php esc_html_e( 'Login', 'woosingle' ); ?>
                </button>
                <button class="auth-modal__tab" data-tab="register">
                    <?php esc_html_e( 'Register', 'woosingle' ); ?>
                </button>
            </div>

            <div class="auth-modal__messages" id="auth-messages"></div>

            <div class="auth-modal__form-wrapper auth-modal__form-wrapper--login">
                <form class="auth-modal__form" id="login-form">
                    <div class="auth-modal__field">
                        <label for="login_username"><?php esc_html_e( 'Email or Username', 'woosingle' ); ?> *</label>
                        <input type="text" name="username" id="login_username" required autocomplete="username">
                    </div>
                    <div class="auth-modal__field">
                        <label for="login_password"><?php esc_html_e( 'Password', 'woosingle' ); ?> *</label>
                        <input type="password" name="password" id="login_password" required autocomplete="current-password">
                    </div>
                    <div class="auth-modal__field auth-modal__field--checkbox">
                        <input type="checkbox" name="remember" id="login_remember" value="true">
                        <label for="login_remember"><?php esc_html_e( 'Remember me', 'woosingle' ); ?></label>
                    </div>
                    <button type="submit" class="auth-modal__btn auth-modal__btn--submit">
                        <?php esc_html_e( 'Login', 'woosingle' ); ?>
                    </button>
                </form>
            </div>

            <div class="auth-modal__form-wrapper auth-modal__form-wrapper--register" style="display: none;">
                <form class="auth-modal__form" id="register-form">
                    <div class="auth-modal__field">
                        <label for="register_username"><?php esc_html_e( 'Username', 'woosingle' ); ?></label>
                        <input type="text" name="username" id="register_username" autocomplete="username">
                    </div>
                    <div class="auth-modal__field">
                        <label for="register_email"><?php esc_html_e( 'Email', 'woosingle' ); ?> *</label>
                        <input type="email" name="email" id="register_email" required autocomplete="email">
                    </div>
                    <div class="auth-modal__field">
                        <label for="register_password"><?php esc_html_e( 'Password', 'woosingle' ); ?> *</label>
                        <input type="password" name="password" id="register_password" required autocomplete="new-password" minlength="6">
                    </div>
                    <div class="auth-modal__field">
                        <label for="register_password_confirm"><?php esc_html_e( 'Confirm Password', 'woosingle' ); ?> *</label>
                        <input type="password" name="password_confirm" id="register_password_confirm" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="auth-modal__btn auth-modal__btn--submit">
                        <?php esc_html_e( 'Register', 'woosingle' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
