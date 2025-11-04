<?php

namespace App\Domain\Services;

interface MailTemplateSettingServiceInterface
{
    public function getSettingsFromS3($tplId, $name);
    public function isRegistedStepMailFromS3($registedKey);
}
