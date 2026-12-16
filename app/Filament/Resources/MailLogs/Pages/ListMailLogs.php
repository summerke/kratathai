<?php

namespace App\Filament\Resources\MailLogs\Pages;

use App\Filament\Resources\MailLogs\MailLogResource;
use App\Models\MailLog;
use Filament\Resources\Pages\ListRecords;

class ListMailLogs extends ListRecords
{
    protected static string $resource = MailLogResource::class;

    public function getTitle(): string
    {
        return __('Mail log');
    }

    public function getSubheading(): string
    {
        return __('"Sent" means the mail server accepted the email. Whether it arrived can not be seen here. Emails stay in this list for :months months.', ['months' => MailLog::MONTHS_KEPT]);
    }
}
