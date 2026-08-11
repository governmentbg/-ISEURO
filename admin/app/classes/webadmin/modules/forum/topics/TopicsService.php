<?php

declare(strict_types=1);

namespace webadmin\modules\forum\topics;

use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDService;
use vakata\database\DBInterface;
use vakata\database\schema\Entity;
use vakata\database\schema\TableQueryMapped;
use vakata\user\User;
use vakata\user\UserManagementInterface;

class TopicsService extends CRUDService
{
    protected UserManagementInterface $usrm;
    protected array $forums = [];

    public function __construct(DBInterface $db, User $user, UserManagementInterface $usrm)
    {
        $this->usrm = $usrm;
        parent::__construct($db, $user, 'forum_topics');
        $forums = [0];
        foreach ($this->db->col("SELECT forum FROM forums WHERE hidden = 0") as $forum) {
            if (!$this->usrm->permissionExists('forums/' . $forum) || $this->user->hasPermission('forums/' . $forum)) {
                $forums[] = $forum;
            }
        }
        $this->forums = $forums;
    }
    /**
     * @return TableQueryMapped<Entity>
     */
    protected function repository(): TableQueryMapped
    {
        $repository = parent::repository();
        $repository->filter('forum', $this->forums);
        if (!$this->isModerator()) {
            $repository->filter('hidden', 0);
        }
        $repository->with('forums');
        return $repository;
    }
    public function getForums(bool $unlockedOnly = false): array
    {
        return $this->db->rows(
            "SELECT forum, name FROM forums
             WHERE forum IN (??) AND hidden = 0" . ($unlockedOnly ? " AND locked = 0" : ""),
            [$this->forums]
        )->toArray('forum', 'name');
    }
    public function listDefaults(): array
    {
        $params = parent::listDefaults();
        $params['o'] = 'updated';
        $params['d'] = '1';
        return $params;
    }
    public function insert(array $data = []): Entity
    {
        $data['created'] = date('Y-m-d H:i:s');
        $data['updated'] = date('Y-m-d H:i:s');
        $data['usr'] = $this->user->getID();
        $forums = $this->getForums(true);
        if (!isset($forums[$data['forum']])) {
            throw new \Exception('Not allowed', 403);
        }
        $entity = parent::insert($data);
        $files = array_filter(explode(',', $data['files'] ?? ''));
        $pos = 0;
        foreach ($files as $file) {
            $this->db->table('forum_topic_files')
                ->insert([ 'topic' => $entity->topic, 'upload' => $file, 'pos' => ++$pos ]);
        }
        return $entity;
    }
    public function update(mixed $id, array $data = []): Entity
    {
        if (!$this->isModerator()) {
            throw new \Exception('Not allowed', 403);
        }
        $entity = $this->read($id);
        $data['created'] = $entity->created;
        $data['updated'] = $entity->updated;
        $data['usr'] = $entity->usr;
        $entity = parent::update($id, $data);
        $files = array_filter(explode(',', $data['files'] ?? ''));
        $this->db->table('forum_topic_files')->filter("topic", $entity->topic)->delete();
        $pos = 0;
        foreach ($files as $file) {
            $this->db->table('forum_topic_files')
                ->insert([ 'topic' => $entity->topic, 'upload' => $file, 'pos' => ++$pos ]);
        }
        return $entity;
    }
    public function delete(mixed $id): void
    {
        throw new \Exception('Not allowed', 403);
    }
    public function seen(int $id): void
    {
        $this->db->query(
            "UPDATE user_forums SET seen = ? WHERE usr = ? AND topic = ?",
            [ date('Y-m-d H:i:s'), $this->user->getID(), $id ]
        );
    }
    public function read(mixed $id): Entity
    {
        $entity = parent::read($id);
        $this->seen($entity->topic);
        $entity->replies = $this->db->tableMapped('forum_posts')->filter('topic', $entity->topic);
        if (!$this->isModerator()) {
            $entity->replies->filter('hidden', 0);
        }
        $entity->replies->sort('created');
        $entity->starred = $this->db->val(
            "SELECT 1 FROM user_forums WHERE usr = ? AND topic = ?",
            [$this->user->getID(), $entity->topic]
        );
        $entity->files = [];
        /** @psalm-suppress all */
        foreach ($entity->forum_topic_files(true)->sort('pos')->columns(['upload']) as $file) {
            $entity->files[] = $file->upload;
        }
        $entity->files = implode(',', $entity->files);
        return $entity;
    }
    public function isModerator(): bool
    {
        return $this->user->hasPermission('forums/moderator');
    }
    public function postReply(array $data): void
    {
        try {
            $topic = $this->read($data['topic'] ?? 0);
        } catch (CRUDException $e) {
            throw new \Exception('Not allowed', 403);
        }
        if ($topic->locked || $topic->hidden) {
            throw new \Exception('Not allowed', 403);
        }
        $post = $this->db->query(
            "INSERT INTO forum_posts (topic, created, usr, content) VALUES (??)",
            [
                $data['topic'],
                date('Y-m-d H:i:s'),
                $this->user->getID(),
                $data['content'] ?? '',
            ]
        )->insertID();
        $files = array_filter(explode(',', $data['files'] ?? ''));
        $pos = 0;
        foreach ($files as $file) {
            $this->db->table('forum_post_files')
                ->insert([ 'post' => $post, 'upload' => $file, 'pos' => ++$pos ]);
        }
        $this->db->query("UPDATE forum_topics SET updated = ? WHERE topic = ?", [date('Y-m-d H:i:s'), $data['topic']]);
        $this->seen($topic->topic);
    }
    public function hideReply(int $id): int
    {
        if (!$this->isModerator()) {
            throw new \Exception('Not allowed', 403);
        }
        $reply = $this->db->row("SELECT * FROM forum_posts WHERE post = ?", [$id]);
        if (!$reply) {
            throw new \Exception('Not allowed', 403);
        }
        try {
            $this->read($reply['topic']);
        } catch (CRUDException $e) {
            throw new \Exception('Not allowed', 403);
        }
        $this->db->query("UPDATE forum_posts SET hidden = 1 WHERE post = ?", $id);
        return (int)$reply['topic'];
    }
    public function showReply(int $id): int
    {
        if (!$this->isModerator()) {
            throw new \Exception('Not allowed', 403);
        }
        $reply = $this->db->row("SELECT * FROM forum_posts WHERE post = ?", [$id]);
        if (!$reply) {
            throw new \Exception('Not allowed', 403);
        }
        try {
            $this->read($reply['topic']);
        } catch (CRUDException $e) {
            throw new \Exception('Not allowed', 403);
        }
        $this->db->query("UPDATE forum_posts SET hidden = 0 WHERE post = ?", $id);
        return (int)$reply['topic'];
    }
    public function addStar(int $id): void
    {
        $this->db->query(
            "INSERT INTO user_forums (usr, topic, created, seen) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE seen = ?",
            [
                $this->user->getID(),
                $id,
                date('Y-m-d H:i:s'),
                date('Y-m-d H:i:s'),
                date('Y-m-d H:i:s')
            ]
        );
    }
    public function removeStar(int $id): void
    {
        $this->db->query(
            "DELETE FROM user_forums WHERE usr = ? AND topic = ?",
            [
                $this->user->getID(),
                $id
            ]
        );
    }
    public function getUnread(int $limit = 5): array
    {
        return $this->db->table('forum_topics')
            ->filter('forum_topics.hidden', 0)
            ->filter('forums.hidden', 0)
            ->filter('user_forums.usr', $this->user->getID())
            ->sort('forum_topics.updated', true)
            ->paginate(1, $limit)
            ->select(['forum_topics.topic', 'forum_topics.name', 'forum_topics.updated', 'user_forums.seen']);
    }
}
