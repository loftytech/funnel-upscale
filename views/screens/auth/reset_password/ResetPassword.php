{{style: /screens/auth/reset_password/styles.scss}}
<div class="wrapper">
	<form class="form-wrapper" method="POST" action="/password/reset?user={{user}}&token={{token}}">
		<h2>Reset Password</h2>
		<div class="form-response">{{message}}</div>
		
		<div class="input-sec">
			<label for="#">New password</label>
			<input type="password" name="new_password" placeholder="Enter new password">
		</div>
		<input type="hidden" name="nocsrf" value="<?php echo $_SESSION['token']; ?>">
		<button type="submit" name="change_password">Reset Password</button>
	</form>
</div>