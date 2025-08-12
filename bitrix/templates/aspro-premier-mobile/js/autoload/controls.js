// reload captcha
$(document).on("click", ".refresh", function (e) {
	var captcha = $(this).parents(".captcha-row");
	e.preventDefault();
	$.ajax({
		url: arAsproOptions["SITE_DIR"] + "ajax/captcha.php",
	}).done(function (text) {
		captcha.find("input[name=captcha_sid],input[name=captcha_code]").val(text);
		captcha.find("img").attr("src", "/bitrix/tools/captcha.php?captcha_sid=" + text);
		captcha.find("input[name=captcha_word]").val("").removeClass("error");
		captcha.find(".captcha_input").removeClass("error").find(".error").remove();
	});
});
