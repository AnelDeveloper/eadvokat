<?php

namespace App\Enums;

enum ReminderKind: string
{
    case DeadlineThreeDays = 'deadline_3';
    case DeadlineOneDay = 'deadline_1';
    case DeadlineDueDay = 'deadline_0';
    case HearingSevenDays = 'hearing_7';
    case HearingThreeDays = 'hearing_3';
    case HearingOneDay = 'hearing_1';
    case FollowUp = 'follow_up';
    case Manual = 'manual';

    /** @return list<self> */
    public static function forDeadlines(): array
    {
        return [self::DeadlineThreeDays, self::DeadlineOneDay, self::DeadlineDueDay];
    }

    /** @return list<self> */
    public static function forHearings(): array
    {
        return [self::HearingSevenDays, self::HearingThreeDays, self::HearingOneDay];
    }
}
