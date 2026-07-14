<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $notification
 * @property ?int $thread
 * @property ?int $sender
 * @property string $title
 * @property string $body
 * @property string $link
 * @property string $sent
 * @property int $reply
 * @property \vakata\collection\Collection<int,NotificationsEntity> $notifications_2
 * @property \vakata\collection\Collection<int,NotificationFilesEntity> $notification_files
 * @property \vakata\collection\Collection<int,NotificationRecipientsEntity> $notification_recipients
 * @property ?UsersEntity $users
 * @property ?NotificationsEntity $notifications_3
 */
class NotificationsEntity extends Entity
{
}
