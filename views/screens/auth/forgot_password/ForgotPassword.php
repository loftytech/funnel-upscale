{{style: /screens/auth/forgot_password/styles.scss}}
<div class="wrapper">
    <div class="form-wrapper">
		<form class="form-wrapper" method="POST" action="/password/forgot">
			<a class="back-icon" href="/">
				<i class="fa-solid fa-arrow-left"></i>
				<span>home</span>
			</a>
			<h2>Forgot Password</h2>
			<div class="form-response">{{message}}</div>

			<div class="input-sec">
				<label for="#">Email address</label>
				<input type="text" name="email" placeholder="Enter your email address">
			</div>
			<input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token']; ?>">
			<button type="submit" name="reset">Reset Password</button>
			<a class="meta" href="/signin">
				<span>Already have an account? </span>
				<span>sign in</span>
			</a>
		</form>
	</div>
</div>