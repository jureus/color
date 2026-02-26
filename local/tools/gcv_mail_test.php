<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

global $USER, $APPLICATION, $DB;

if (!$USER || !$USER->IsAdmin()) {
	\CHTTP::SetStatus("403 Forbidden");
	echo "403 Forbidden";
	die();
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/local/php_interface/include/gcv_mail.php';

use Gcv\Mail\OrderMail;

$APPLICATION->SetTitle("GCV: тестовая отправка/preview писем по заказу");

$orderId   = isset($_REQUEST['order_id']) ? (int)$_REQUEST['order_id'] : 0;
$email     = isset($_REQUEST['email']) ? trim((string)$_REQUEST['email']) : '';
$statusId  = isset($_REQUEST['status_id']) ? trim((string)$_REQUEST['status_id']) : 'P';

$result = null;
$queueResult = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
	$action = (string)($_POST['action'] ?? '');

	if ($action === 'send') {
		$result = OrderMail::sendNewOrderEmail($orderId, $email, true);

	} elseif ($action === 'preview') {
		$result = OrderMail::buildNewOrderHtmlPreview($orderId, $email);

	} elseif ($action === 'preview_status') {
		$statusId = trim((string)($_POST['status_id'] ?? ''));
		$result = OrderMail::buildStatusChangedHtmlPreview($orderId, $email, $statusId);

	} elseif ($action === 'flush_queue') {
		$before = (int)$DB->Query("SELECT COUNT(*) CNT FROM b_event WHERE SUCCESS_EXEC='N'")->Fetch()['CNT'];
		\CEvent::CheckEvents();
		$after = (int)$DB->Query("SELECT COUNT(*) CNT FROM b_event WHERE SUCCESS_EXEC='N'")->Fetch()['CNT'];

		$queueResult = [
				'before' => $before,
				'after'  => $after,
		];
	}
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';
?>

	<form method="post" style="max-width: 900px;">
		<?=bitrix_sessid_post();?>

		<div style="margin: 0 0 12px 0;">
			<label style="display:block; margin-bottom:6px; font-weight:700;">ID заказа</label>
			<input type="number" name="order_id" value="<?=htmlspecialcharsbx((string)$orderId)?>" style="width: 320px; padding: 8px;">
		</div>

		<div style="margin: 0 0 12px 0;">
			<label style="display:block; margin-bottom:6px; font-weight:700;">Email (для preview/отправки)</label>
			<input type="text" name="email" value="<?=htmlspecialcharsbx($email)?>" style="width: 420px; padding: 8px;">
		</div>

		<div style="margin: 0 0 12px 0;">
			<label style="display:block; margin-bottom:6px; font-weight:700;">STATUS_ID (для события смены статуса)</label>
			<select name="status_id" style="width: 220px; padding: 8px;">
				<option value="P" <?=($statusId === 'P' ? 'selected' : '')?>>P — Оплачен, формируется к отправке</option>
				<option value="F" <?=($statusId === 'F' ? 'selected' : '')?>>F — Выполнен</option>
			</select>
		</div>

		<input type="hidden" name="action" value="send">
		<button type="submit" class="adm-btn-save">Поставить в очередь: GCV_SALE_NEW_ORDER</button>
	</form>

	<form method="post" style="max-width: 900px; margin-top: 10px;" onsubmit="return gcvFillAndSubmit(this, 'preview');">
		<?=bitrix_sessid_post();?>
		<input type="hidden" name="order_id" value="">
		<input type="hidden" name="email" value="">
		<input type="hidden" name="action" value="preview">
		<button type="submit" class="adm-btn">Сгенерировать HTML-preview: GCV_SALE_NEW_ORDER</button>
	</form>

	<form method="post" style="max-width: 900px; margin-top: 10px;" onsubmit="return gcvFillAndSubmit(this, 'preview_status');">
		<?=bitrix_sessid_post();?>
		<input type="hidden" name="order_id" value="">
		<input type="hidden" name="email" value="">
		<input type="hidden" name="status_id" value="">
		<input type="hidden" name="action" value="preview_status">
		<button type="submit" class="adm-btn">Сгенерировать HTML-preview: GCV_SALE_STATUS_CHANGED</button>
	</form>

	<script>
		function gcvFillAndSubmit(form, mode) {
			var orderInput = document.querySelector('input[name="order_id"]');
			var emailInput = document.querySelector('input[name="email"]');
			var statusSelect = document.querySelector('select[name="status_id"]');

			if (!orderInput || !emailInput) {
				alert('Не найдены поля order_id/email на странице');
				return false;
			}

			var orderId = parseInt(orderInput.value || '0', 10);
			var email = (emailInput.value || '').trim();

			if (!orderId || orderId <= 0) {
				alert('Укажи ID заказа (>0)');
				return false;
			}
			if (!email) {
				alert('Укажи email для предпросмотра');
				return false;
			}

			form.querySelector('input[name="order_id"]').value = orderId;
			form.querySelector('input[name="email"]').value = email;

			if (mode === 'preview_status') {
				if (!statusSelect) {
					alert('Не найден выбор STATUS_ID на странице');
					return false;
				}
				var statusId = (statusSelect.value || '').trim();
				if (!statusId) {
					alert('Выбери STATUS_ID');
					return false;
				}
				form.querySelector('input[name="status_id"]').value = statusId;
			}

			return true;
		}
	</script>

	<div>
		<form method="post" style="max-width: 900px; margin-top: 14px;">
			<?=bitrix_sessid_post();?>
			<input type="hidden" name="action" value="flush_queue">
			<button type="submit" class="adm-btn">Принудительно отправить очередь (CEvent::CheckEvents)</button>
		</form>
	</div>

	<hr style="margin: 18px 0;">

<?php if (is_array($result)): ?>
	<div style="padding: 12px; background: <?=($result['ok'] ? '#e6ffed' : '#ffecec')?>; border: 1px solid <?=($result['ok'] ? '#a7f3d0' : '#fecaca')?>;">
		<b><?=htmlspecialcharsbx($result['ok'] ? 'OK' : 'ERROR')?></b><br>
		<?=htmlspecialcharsbx($result['message'])?>
	</div>

	<?php if (!empty($result['url'])): ?>
		<div style="margin-top:10px;">
			<b>Ссылка на предпросмотр:</b>
			<a href="<?=htmlspecialcharsbx($result['url'])?>" target="_blank"><?=htmlspecialcharsbx($result['url'])?></a>
		</div>
	<?php endif; ?>
<?php endif; ?>

	<div style="">
		<?php if (is_array($queueResult)): ?>
			<div style="margin-top: 14px; padding: 12px; background: #eef6ff; border: 1px solid #bfdbfe;">
				<b>Очередь обработана</b><br>
				Было неотправленных: <?= (int)$queueResult['before'] ?><br>
				Стало неотправленных: <?= (int)$queueResult['after'] ?>
			</div>
		<?php endif; ?>
	</div>

	<div style="">
		<?php
		echo '<h3 style="margin-top:16px;">Последние записи в b_event</h3><pre style="white-space:pre-wrap; background:#f7f7f7; border:1px solid #e5e7eb; padding:12px;">';
		$res = $DB->Query("SELECT ID, EVENT_NAME, SUCCESS_EXEC, DATE_EXEC FROM b_event ORDER BY ID DESC LIMIT 10");
		while ($row = $res->Fetch()) {
			print_r($row);
		}
		echo '</pre>';

		echo '<h3 style="margin-top:16px;">b_event: подробности по ID=2256</h3>';
		$row = $DB->Query("SELECT * FROM b_event WHERE ID=2256")->Fetch();
		echo '<pre style="white-space:pre-wrap; background:#f7f7f7; border:1px solid #e5e7eb; padding:12px;">';
		echo htmlspecialcharsbx(print_r($row, true));
		echo '</pre>';

		?>
	</div>



<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';