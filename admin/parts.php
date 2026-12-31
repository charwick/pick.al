<?php function userbar($sql, $backlink=null, $backtext=null): void {
	global $user;
	$user = $sql->current_user();
	if (!$user) {
		header("Location: /");
		die();
	} ?>
	<div id="userbar">
		<?php if ($backlink) echo "<a href='{$backlink}' id='backlink'>← <span>Back to</span> {$backtext}</a>"; ?>
		<a href="/" id="logo">Pick.al</a>
		<div id="rightside">
			<a href="/admin/user">
				<img src="https://www.gravatar.com/avatar/<?= md5(strtolower(trim($user->email))); ?>?s=40&d=mp" class="gravatar" />
				<?= $user->username; ?>
			</a>
			<a href="/" id="logout">Log out</a>
		</div>
	</div>
<?php }

function footer(): void {
	global $user; ?>
	<footer id="footer">
		<span>Pick.al is developed and maintained by <a href="https://cameronharwick.com">Cameron Harwick</a></span>
		<?php if ($user) { ?>
			<span><a href="https://github.com/charwick/pick.al/issues">Report a bug / Suggest a feature</a></span>
		<?php } ?>
	</footer>
	<?php if ($user) reauth_dialog(); ?>
<?php }

function headermeta($admin=false, $assets=[]): void {
	embed_asset('ajax.js');
	if ($admin) {
		embed_asset('admin.css');
		embed_asset('common.js');
	} else {
		embed_asset('picker.css');
		embed_asset('picker.js');
	}
	foreach ($assets as $asset) embed_asset($asset); ?>
	<meta name="viewport" content="width=device-width, maximum-scale=1, minimum-scale=1" />
	
	<link rel="manifest" href="/manifest.webmanifest">
	<link rel="icon" type="image/png" sizes="32x32" href="/icon/icon-32.png">
	<link rel="shortcut icon" sizes="192x192" href="/icon/icon-192.png">
	<link rel="apple-touch-icon" href="/icon/icon-192.png">
	<meta name="msapplication-TileImage" content="/icon/icon-192.png">
	<script>
		if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(console.error);
	</script>
<?php }

function reauth_dialog(): void {
	global $user; ?>
	<dialog id="reauth" data-user-id="<?= (int)$user->id; ?>">
		<form id="reauth-form">
			<h2>Session expired</h2>
			<p>Log back in as <strong><?= htmlspecialchars($user->username, ENT_QUOTES, 'UTF-8'); ?></strong></p>
			<input id="reauth-password" name="password" type="password" autocomplete="current-password" required autofocus placeholder="Password">
			<p id="reauth-error" role="alert" hidden></p>
			<button type="submit">Continue</button>
		</form>
	</dialog>
<?php }

//Increment version to invalidate cache
function embed_asset(string $asset): void {
	$assets = [ // filename => [path, version]
		'ajax.js' => ['', 2],
		'common.js' => ['/admin/js', 2],
		'class.js' => ['/admin/js', 10],
		'search.js' => ['/admin/js', 4],
		'user.js' => ['/admin/js', 4],
		'schema.js' => ['/admin/js', 6],
		'admin.css' => ['/admin', 4],
		'picker.js' => ['', 12],
		'picker.css' => ['', 9],
		'login.js' => ['/login', 2],
		'login.css' => ['/login', 1]
	];

	if (!isset($assets[$asset])) return;
	$ext = explode('.', $asset)[1];
	$path = $assets[$asset][0];
	$version = $assets[$asset][1];
	if ($ext=='js') echo "<script src='{$path}/{$asset}?version={$version}' defer></script>";
	elseif ($ext=='css') echo "<link rel='stylesheet' href='{$path}/{$asset}?version={$version}' media='all'>";
}