<?php

namespace Design2u\Syncms\MS;

use Bitrix\Main\Web\Json;

trait HasPrintTemplates
{
    public function getAllEmbeddedTemplates(): self
    {
        return $this
            ->setPersonalPartHref("metadata/embeddedtemplate/")
            ->jsonGet();
    }

    public function downloadPDFByIDTemplate(string $idInvoice, array $downloadPDFByMetaTemplate, string $pathToDownload)
    {
        $arBody = [
            "template" => [
                "meta" => $downloadPDFByMetaTemplate
            ],
            "extension" => "pdf"
        ];

        $pdfContent = $this
            ->setPersonalPartHref($idInvoice . "/export")
            ->setAllBodyFields($arBody)
            ->enabledRawHttpResponse()
            ->jsonPost()
            ->getResponse();

        file_put_contents($pathToDownload, $pdfContent);

        return $this;
    }
}