<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $usr
 * @property string $name
 * @property string $mail
 * @property int $tfa
 * @property int $disabled
 * @property ?int $avatar
 * @property ?string $avatar_data
 * @property ?string $data
 * @property ?string $push
 * @property ?string $sessions
 * @property \vakata\collection\Collection<int,LogEntity> $log
 * @property \vakata\collection\Collection<int,LogSystemEntity> $log_system
 * @property \vakata\collection\Collection<int,UserGroupsEntity> $user_groups
 * @property \vakata\collection\Collection<int,UserGroupsProvisionalEntity> $user_groups_provisional
 * @property \vakata\collection\Collection<int,OrganizationEntity> $organization
 * @property \vakata\collection\Collection<int,UserProvidersEntity> $user_providers
 * @property \vakata\collection\Collection<int,CollectionsEntity> $collections
 * @property \vakata\collection\Collection<int,UploadsEntity> $uploads
 * @property \vakata\collection\Collection<int,NewsEntity> $news
 * @property \vakata\collection\Collection<int,GalleriesEntity> $galleries
 * @property \vakata\collection\Collection<int,TreeDataEntity> $tree_data
 * @property \vakata\collection\Collection<int,TreeDataPubEntity> $tree_data_pub
 * @property \vakata\collection\Collection<int,LanguagesEntity> $languages
 * @property \vakata\collection\Collection<int,SitesEntity> $sites
 * @property \vakata\collection\Collection<int,ForumsEntity> $forums
 * @property \vakata\collection\Collection<int,ForumTopicsEntity> $forum_topics
 * @property \vakata\collection\Collection<int,ForumPostsEntity> $forum_posts
 * @property \vakata\collection\Collection<int,UserForumsEntity> $user_forums
 * @property \vakata\collection\Collection<int,NotificationsEntity> $notifications
 * @property \vakata\collection\Collection<int,NotificationRecipientsEntity> $notification_recipients
 * @property ?UploadsEntity $uploads_2
 */
class UsersEntity extends Entity
{
}
