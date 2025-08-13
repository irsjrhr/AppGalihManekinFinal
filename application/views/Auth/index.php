    <div class="decorative-elements"></div>
    
    <div class="register-container">
    	<div class="brand-logo">
    		<i class="fas fa-cut"></i>
    		<div class="brand-title">Barber</div>
    		<div class="brand-subtitle">Premium Cut</div>
    	</div>

    	<h2 class="form-title">Login Your Account</h2>

    	<?php if(isset($error)): ?>
    		<div class="alert alert-danger">
    			<?php echo $error; ?>
    		</div>
    	<?php endif; ?>

    	<form id="registerForm" method="POST" action="<?php echo base_url('auth/register'); ?>">
    		<div class="form-group">
    			<label class="form-label">Username</label>
    			<input type="text" name="user" class="form-input" placeholder="Choose a username" required>
    			<div class="error-message">Username must be at least 3 characters</div>
    		</div>

    		<div class="form-group" style="position: relative;">
    			<label class="form-label">Password</label>
    			<input type="password" name="password" id="password" class="form-input" placeholder="Create a strong password" required>
    			<i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
    		</div>

    		<button type="submit" class="register-btn">
    			<i class="fas fa-door" style="margin-right: 8px;"></i>
    			Login
    		</button>
    	</form>

    	<div class="divider">
    		<span>or</span>
    	</div>

    	<div class="login-link">
    		Dont have an account? 
    		<a href="<?php echo base_url('Auth/sign'); ?>">Sign In</a>
    	</div>
    </div>


    <script src="<?= base_url() ?>asset/js/jquery.min.js"></script>
    <script type="text/javascript" src="<?= base_url() ?>asset/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="<?= base_url() ?>asset/js/api.js"></script>


    <script type="text/javascript">
    	$(document).ready(function() {
    		$('form').on('submit', function(e) {
    			e.preventDefault();
    			var form = $(this);
    			var data_post = form.serialize();
    			var url_endpoint = URL_SERVICE_CI + "account/post_login"
    			loader_page('show');
    			post_API( url_endpoint, data_post, function(response) {

    				console.log( response );
    				loader_page('hide', null);
    				var msg = response.msg;
    				Swal.fire( msg );

    				if ( response.status == true ) {


    					var user = form.find('[name=user]').val();

    					url_endpoint = URL_SERVICE_CI + "account";
    					get_row( url_endpoint , {by_user:user}, function( response ) {
    						var user_db = response.user;
    						var level_db = response.level;
    						// Kalo login berhasil, maka direct ke Auth/set_sesi/?user={user_id}
    						window.location.href = BASE_URL_PAGE + `Auth/set_sesi?user=${user_db}&level=${level_db}&source_file_profile=${response.source_file_profile}`;
    					} );
    				}
    			});
    		});
    	});
    </script>

