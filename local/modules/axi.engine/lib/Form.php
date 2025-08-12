<?php

namespace Axi;

class Form
{
	public static function renderField($arData): string
	{
		$widthClass = $arData['WIDTH'] ? "form__field--{$arData['WIDTH']}" : "";

		$sFieldBody = self::renderFieldBody($arData);

		return <<<FLD
<div class="form__field {$widthClass}">
    {$sFieldBody}
</div>
FLD;
	}

	private static function renderFieldBody($arData): string
	{
		$sFieldBody = "";
		switch ($arData['TYPE']) {
			case 'LIST':
				foreach ($arData['VALUES'] as $i => $arRow) {
					$arRow['LABEL']    = $i == 0 ? $arData['LABEL'] : "";
					$name              = $arRow['VALUE'];
					$value             = $arRow['NAME'];
					$arRow['VALUE']    = $value;
					$arRow['NAME']     = $name;
					$arRow['READONLY'] = 'Y';

					$sFieldBody .= self::renderLabel($arRow);
					$sFieldBody .= self::renderInput($arRow);
					$sFieldBody .= self::renderLabelError($arRow);
				}
				break;

			default:
				$sFieldBody .= self::renderLabel($arData);
				$sFieldBody .= self::renderInput($arData);
				$sFieldBody .= self::renderLabelError($arData);
		}

		return $sFieldBody;
	}

	private static function renderLabel($arData): string
	{
		if (trim($arData['LABEL']) === "") {
			return "";
		}

		if ($arData['REQUIRED'] == 'Y') {
			$arData['LABEL'] .= " <i>*</i>";
		}

		return <<<LBL
<label for="{$arData['NAME']}" class="form__field-label">{$arData['LABEL']}</label>
LBL;
	}

	private static function renderInput($arData)
	{
		global $APPLICATION;

		$requiredClass = $arData['REQUIRED'] == 'Y' ? "is-required" : "";
		$disabledClass = $arData['DISABLED'] == 'Y' ? "disabled" : "";
		$autocomplete  = $arData['TYPE'] == 'password' ? 'new-password' : 'off';
		$readonly      = $arData['READONLY'] == 'Y' ? 'readonly' : '';
		$addAttributes = self::getAddAttributes($arData);
		$addHandlers   = self::getAddHandlers($arData['HANDLERS']);

		if (!$arData['TYPE']) {
			$arData['TYPE'] = 'text';
		}

		$icon = "";
		if ($arData['DATE_MIN'] || $arData['DATE_MAX']) {
			$icon = "<i></i>";
		}
		switch ($arData['TYPE']) {
			case 'grade':
				ob_start();
				$APPLICATION->IncludeComponent(
					'axi:catalog.element.rating',
					'',
					[
						'INTERACTIVE' => 'Y',
						'INPUT'       => $arData,
					]
				);

				return ob_get_clean();

			case 'select':
			case 'selectgroup':
				if ($arData['TYPE'] == 'selectgroup') {
					$options = self::renderSelectGroupedOptions($arData);
				} else {
					$options = self::renderSelectOptions($arData);
				}

				return <<<SLCT
<select class="form__select form-select {$requiredClass} {$disabledClass}"
        id="{$arData['NAME']}"
        data-type="{$arData['DATA_TYPE']}"
        name="{$arData['NAME']}"
        data-code="{$arData['SID']}"
        data-required="{$arData['REQUIRED']}"
        {$readonly}
        {$addHandlers}
>
{$options}
</select>
SLCT;

			case 'textarea':
				return <<<TXA
<textarea class="form__textarea {$requiredClass} {$disabledClass}"
          id="{$arData['NAME']}"
          autocomplete="{$autocomplete}"
          name="{$arData['NAME']}"
          data-code="{$arData['SID']}"
          data-required="{$arData['REQUIRED']}"
          placeholder="{$arData['LABEL']}"
          {$readonly}
          {$addAttributes}
          {$addHandlers}
>{$arData['VALUE']}</textarea>
TXA;

			default:
				return <<<TXT
<input class="form__input {$requiredClass} {$disabledClass}"
       id="{$arData['NAME']}"
       type="{$arData['TYPE']}"
       data-type="{$arData['DATA_TYPE']}"
       autocomplete="{$autocomplete}"
       name="{$arData['NAME']}"
       value="{$arData['VALUE']}"
       title="{$arData['VALUE']}"
       data-code="{$arData['SID']}"
       data-required="{$arData['REQUIRED']}"
       placeholder="{$arData['LABEL']}"
       {$readonly}
       {$addAttributes}
       {$addHandlers}
/>
{$icon}
TXT;
		}
	}

	private static function getAddAttributes($arData): string
	{
		$sAttributes = "";

		foreach ($arData as $key => $value) {
			if (in_array(
				$key,
				['DATE_INIT', 'DATE_MIN', 'DATE_MAX', 'HIDDEN_NAME', 'INPUT_FROM', 'INPUT_TO', 'WEEKENDS']
			)
			) {
				if (is_array($value)) {
					$value = implode(';', $value);
				}
				$sData       = str_replace('_', '-', mb_strtolower($key));
				$sAttributes .= " data-{$sData}='{$value}'";
			}
		}

		return $sAttributes;
	}

	private static function getAddHandlers($arHandlers): string
	{
		$sHandlers = "";

		foreach ($arHandlers as $handler => $function) {
			$sHandlers .= " {$handler}='{$function}'";
		}

		return $sHandlers;
	}

	public static function renderSelectGroupedOptions($arData): string
	{
		$sOptions = "<option selected disabled></option>";
		foreach ($arData['OPTIONS'] as $label => $arGroup) {
			$sOptions .= "<optgroup label='{$label}'>";
			foreach ($arGroup as $value => $name) {
				$sOptions .= "<option value='{$value}'>{$name}</option>";
			}
			$sOptions .= "</optgroup>";
		}

		return $sOptions;
	}

	public static function renderSelectOptions($arData): string
	{
		$sOptions = "";
		foreach ($arData['OPTIONS'] as $i => $option) {
			if (!$arData['VALUE']) {
				$selected = $i == 0 ? "selected" : "";
			} else {
				$value    = is_array($option) ? $option['VALUE'] : $option;
				$selected = $arData['VALUE'] == $value ? "selected" : "";
			}

			$data = $disabled = $title = "";
			if (is_array($option)) {
				$name = $option['NAME'];
				$data = "data-value='{$option['VALUE']}'";
				$data .= " data-order='{$i}'";

				if ($option['DISABLED'] == 'Y') {
					$disabled = "disabled";
				}
				if ($option['TITLE']) {
					$title = "title='{$option['TITLE']}'";
				}
			} else {
				$name = $option;
			}
			if (!$name) {
				$disabled = "disabled";
			}
			$sOptions .= "<option {$selected} {$data} {$title} {$disabled}>{$name}</option>";
		}

		return $sOptions;
	}

	private static function renderLabelError($arData): string
	{
		if (!$arData['ERROR']) {
			$arData['ERROR'] = "Поле не заполнено";
		}

		return <<<LBL
<label for="{$arData['NAME']}" class="form__field-error">{$arData['ERROR']}</label>
LBL;
	}

	public static function renderHidden($arData)
	{
		return self::renderInput($arData);
	}
}
