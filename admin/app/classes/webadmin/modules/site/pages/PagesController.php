<?php

declare(strict_types=1);

namespace webadmin\modules\site\pages;

use webadmin\App;
use vakata\http\Request as Request;
use vakata\http\Response as Response;
use vakata\http\Uri as Url;
use League\Plates\Engine as Views;
use vakata\html\Form;
use vakata\html\Field;
use vakata\config\Config;
use vakata\user\User;
use vakata\intl\Intl;
use vakata\phptree\Node;

class PagesController
{
    public static function permissions(): array
    {
        return ['pages/publish', 'pages/structure', 'pages/permissions', 'pages/widgets'];
    }

    private PagesService $service;
    protected App $app;
    protected Form $settingsForm;
    protected Form $permissionsForm;

    public function __construct(PagesService $service, Intl $intl, User $user, App $app)
    {
        if (!$user->site) {
            throw new \Exception('No site for user');
        }
        $this->app = $app;
        $this->service = $service;
        $this->settingsForm = (new Form())
            ->addField(new Field('text', ['name' => 'url'], ['label' => 'pages.fields.url']))
            ->addField(new Field('text', ['name' => 'redirect'], ['label' => 'pages.fields.redirect']))
            ->addField(new Field('text', ['name' => 'title_abbr'], ['label' => 'pages.fields.abbr']))
            ->addField(new Field('text', ['name' => 'title_short'], ['label' => 'pages.fields.short']))
            ->addField(new Field('text', ['name' => 'title_full'], ['label' => 'pages.fields.long']))
            ->addField(
                new Field(
                    'select',
                    ['name' => 'menu'],
                    ['label' => 'pages.settings.menu', 'values' => $this->service->menus() ]
                )
            )
            ->addField(
                new Field('checkbox', ['name' => 'sitemap'], ['label' => 'pages.settings.sitemap', 'nobr' => 1])
            )
            ->addField(
                new Field('checkbox', ['name' => 'parentmenu'], ['label' => 'pages.settings.parentmenu', 'nobr' => 1])
            )
            ->addField(
                new Field('checkbox', ['name' => 'breadcrumb'], ['label' => 'pages.settings.inbreadcrumb', 'nobr' => 1])
            )
            ->addField(
                new Field(
                    'checkbox',
                    ['name' => 'nocache'],
                    [
                        'label' => 'pages.fields.cache',
                        'nobr' => 1
                    ]
                )
            )
            ->addField(new Field('text', ['name' => 'title_meta'], ['label' => 'pages.settings.metatitle']))
            ->addField(new Field('text', ['name' => 'author'], ['label' => 'pages.settings.metaauthor']))
            ->addField(new Field('text', ['name' => 'robots'], ['label' => 'pages.settings.metarobots']))
            ->addField(new Field('text', ['name' => 'keywords'], ['label' => 'pages.settings.metakeywords']))
            ->addField(
                new Field(
                    'textarea',
                    [ 'rows' => '3', 'name' => 'description'],
                    ['label' => 'pages.settings.metadescription']
                )
            )
            ->addField(new Field('textarea', ['name' => 'head'], ['label' => 'pages.settings.additionalhtml']))
            ->addField(
                new Field(
                    'select',
                    ['name' => 'metatype'],
                    [
                        'label' => 'pages.settings.metatype',
                        'values' => [
                            'article' => 'article',
                            'website' => 'website',
                            'profile' => 'profile',
                            'video.movie' => 'video.movie'
                        ]
                    ]
                )
            )
            ->setLayout([
                'pages.settings.paths',
                ['url', 'redirect'],
                //'pages.settings.names',
                //['title_abbr', 'title_short'],
                //['title_full'],
                'pages.settings.settings',
                ['menu'],
                ['sitemap', 'parentmenu', 'breadcrumb'],
                'pages.settings.indexing',
                ['metatype','keywords', 'robots', 'author'],
                ['description'],
                'pages.settings.advanced',
                ['nocache'],
                ['head']
            ]);
        $this->permissionsForm = (new Form())
            ->addField(
                new Field(
                    'tree',
                    ['name' => 'editors'],
                    [
                        'label' => 'pages.fields.editors',
                        'multiple' => true,
                        'values' => $this->service->permissionOptions($intl),
                        'plugins' => ['checkbox']
                    ]
                )
            )
            ->addField(
                new Field(
                    'tree',
                    ['name' => 'publishers'],
                    [
                        'label' => 'pages.fields.publishers',
                        'multiple' => true,
                        'values' => $this->service->permissionOptions($intl),
                        'plugins' => ['checkbox']
                    ]
                )
            );
    }

    public function getIndex(Response $res, Url $url, Views $views): Response
    {
        if (!$views->getFolders()->exists('pages')) {
            $views->addFolder('pages', __DIR__ . '/views');
        }
        $module = $url->getSegment(0);
        return $res->setBody(
            $views->render(
                'pages::index',
                [
                    'name'              => $module,
                    'languages'         => $this->service->availableLanguages(),
                    'structPermission'  => $this->service->canChangeStructure(),
                    'publishPermission' => $this->service->canPublish(),
                    'changePermission'  => $this->service->canChangePermissions(),
                    'widgetPermission'  => $this->service->canChangeWidgets(),
                    'permissions'       => $this->permissionsForm,
                    'settings'          => $this->settingsForm,
                    'widgetsForm'       => '',
                    'templates'         => $this->getMasterTemplates(),
                    'widgets'           => $this->getWidgets()
                ]
            )
        );
    }

    protected function nodeToArray(Node $node): array
    {
        return [
            'id'        => $node->id,
            'text'      => $node->data['title'] ?? ' ',
            'li_attr'   => [
                'class' => isset($node->data['hidden']) && (int)$node->data['hidden'] ? 'tree-hidden' : ''
            ],
            'a_attr'   => [
                'title' => $node->id,
                'class' => isset($node->data['stale']) && $node->data['stale'] ? 'tree-stale' : ''
            ],
            'children'  => $node->hasChildren(),
            'icon'      => 'ui large file alternate outline icon',
            'data'      => [ ]
        ];
    }
    public function getNode(Request $req, Response $res): Response
    {
        try {
            $temp = (int)$req->getQuery('id') ?
                $this->service->getChildren($req->getQuery('id', 0, 'int'), $req->getQuery('lang', 1, 'int')) :
                $this->service->getRoots($req->getQuery('lang', 1, 'int'));
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        $rslt = [];
        foreach ($temp as $node) {
            $rslt[] = $this->nodeToArray($node);
        }
        return $res
            ->setBody(json_encode($rslt, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getNodes(Request $req, Response $res): Response
    {
        $ids  = array_filter(explode(',', $req->getQuery('id')));
        $lang = $req->getQuery('lang', 1, 'int');
        try {
            $nodes = $this->service->getNodes($ids, $lang);
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }

        $rslt = [];
        foreach ($nodes as $id => $children) {
            $temp = [];
            foreach ($children as $node) {
                $temp[] = $this->nodeToArray($node);
            }
            $rslt[$id] = $temp;
        }
        return $res
            ->setBody(json_encode($rslt, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getData(Request $req, Response $res, Views $views, Intl $intl): Response
    {
        $id   = (int)$req->getQuery('id');
        $lang = $req->getQuery('lang', 1, 'int');
        try {
            $node = $this->service->getNode($id, $lang);
        } catch (PagesException $e) {
            return $res->withStatus(403);
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        $data = count($node->data) ? $node->data : [ 'id' => $id, 'lang' => $lang, 'content' => '' ];
        $settings = json_decode($data['settings'] ?? '', true) ?? [];
        $permissions = json_decode($data['permissions'] ?? '', true) ?? [];
        /* @phan-suppress-next-line PhanCoalescingAlwaysNull */
        $content = json_decode($data['content'] ?? '', true) ?? [];
        /* @phan-suppress-next-line PhanCoalescingAlwaysNull */
        $widgets = $content['widgets'] ?? [];
        /* @phan-suppress-next-line PhanImpossibleCondition */
        if (!isset($widgets['widget_main'])) {
            /* @phan-suppress-next-line PhanUselessBinaryAddRight */
            $widgets = [ 'widget_main' => ['__hidden' => '0'] ] + $widgets;
        }
        $zones = [];
        $templates = $this->getMasterTemplates();
        if (!isset($data['template'])) {
            $data['template'] = 1;
        }
        foreach ($templates as $template) {
            /* @phan-suppress-next-line PhanTypePossiblyInvalidDimOffset */
            if ($data['template'] == $template['template']) {
                $zones = json_decode($template['zones'] ?? '[]', true);
            }
        }
        if (!is_array($zones)) {
            $zones = [];
        }
        $zones[] = 'main';
        $zones = array_unique($zones);

        unset($content['widgets']);
        $forms = $this->widgetsForms($widgets, [ 'id' => $id, 'lang' => $lang ]);
        $data['html'] = [
            'widgets' => implode(
                '',
                array_map(
                    function ($v, $k) use ($views, $intl, $zones) {
                        $k = (string)$k;
                        $hidden = (int)$v->getField('__hidden')->getValue();

                        $zone = ($v->getField('__zone')->getValue() ?? 'main') ?: 'main';
                        $dropdown = '<div ' .
                            'class="ui widget-zone teal icon compact mini right floated pointing dropdown button">' .
                            '<i class="th icon"></i>' .
                            '<div class="menu">';
                        foreach ($zones as $z) {
                            $dropdown .= '<div class="' . ($z === $zone ? 'selected' : '') . ' item">' . $z . '</div>';
                        }
                        $dropdown .= '</div></div>';

                        return '<div data-serialize="' . $k . '" ' .
                            ($k === 'widget_main' ? 'class="widget_main"' : '') . '>' .
                            '<button class="ui widget-remove red icon compact mini right floated button">' .
                            '<i class="close icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-toggle ' .
                                ($hidden ? 'orange' : 'teal') . ' icon compact mini right floated button">' .
                            '<i class="' . ($hidden ? 'eye slash' : 'eye') . ' icon"></i>' .
                            '</button>' .
                            $dropdown .
                            '<button class="ui widget-down teal icon compact mini right floated button">' .
                            '<i class="chevron down icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-up teal icon compact mini right floated button">' .
                            '<i class="chevron up icon"></i>' .
                            '</button>' .
                            '<span class="widget-title">' . $intl(preg_replace('(__\d+$)', '', $k)) . '</span>' .
                            $views->render('webadmin::form', ['form' => $v]) .
                            '</div>';
                    },
                    $forms,
                    array_keys($forms)
                )
            ),
            'settings' => $views->render(
                'webadmin::form',
                ['form' => (clone $this->settingsForm)->populate($settings)]
            ),
            'permissions' => $views->render('webadmin::form', [
                'form' => (clone $this->permissionsForm)->populate($permissions)
            ]),
            'templates' => []
        ];
        foreach ($this->getMasterTemplates() as $template) {
            $data['html']['templates'][$template['template']] = $views->render('webadmin::form', [
                'form' => $this->getTemplate(
                    $template['base'],
                    $content[$template['template']] ?? [],
                    [ 'id' => $id, 'lang' => $lang ]
                )
            ]);
        }
        return $res
            ->setBody(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getSearch(Request $req, Response $res): Response
    {
        $query = $req->getQuery('str');
        $lang  = $req->getQuery('lang', 1, 'int');
        try {
            $ids = $this->service->searchParents($query, $lang);
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode($ids, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postCreate(Request $req, Response $res): Response
    {

        try {
            $id = $this->service->createNode(
                (int)$req->getPost('id'),
                $req->getPost('pos'),
                $req->getPost('lang', 1, 'int'),
                $req->getPost('title')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(
                json_encode([ 'id' => $id ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
            )
            ->withHeader('Content-Type', 'application/json');
    }
    public function postMove(Request $req, Response $res): Response
    {
        try {
            $this->service->moveNode(
                (int)$req->getPost('id'),
                (int)$req->getPost('parent'),
                (int)$req->getPost('position')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode([], JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postCopy(Request $req, Response $res): Response
    {
        try {
            $this->service->copyNode(
                (int)$req->getPost('id'),
                (int)$req->getPost('parent'),
                $req->getPost('position') !== null ? (int)$req->getPost('position') : null
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode([], JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postRemove(Request $req, Response $res): Response
    {
        try {
            $this->service->removeNode(
                (int)$req->getPost('id')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode([], JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getVersions(Request $req, Response $res): Response
    {
        try {
            $rslt = $this->service->nodeVersions(
                (int)$req->getQuery('id'),
                $req->getQuery('lang', 1, 'int')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode($rslt, JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getVersion(Request $req, Response $res, Views $views, Intl $intl): Response
    {
        try {
            $rslt = $this->service->nodeVersion(
                (int)$req->getQuery('id'),
                $req->getQuery('lang', 1, 'int'),
                (int)$req->getQuery('version')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        $settings = json_decode($rslt['settings'] ?? '', true) ?? [];
        $permissions = json_decode($rslt['permissions'] ?? '', true) ?? [];
        $content = json_decode($rslt['content'] ?? '', true) ?? [];
        $widgets = $content['widgets'] ?? [];
        unset($content['widgets']);
        $forms = $this->widgetsForms(
            $widgets,
            [ 'id' => (int)$req->getQuery('id'), 'lang' => $req->getQuery('lang', 1, 'int') ]
        );

        $zones = [];
        $templates = $this->getMasterTemplates();
        if (!isset($rslt['template'])) {
            $rslt['template'] = 1;
        }
        foreach ($templates as $template) {
            if ($rslt['template'] == $template['template']) {
                $zones = json_decode($template['zones'] ?? '[]', true);
            }
        }
        if (!is_array($zones)) {
            $zones = [];
        }
        $zones[] = 'main';
        $zones = array_unique($zones);

        $rslt['html'] = [
            'widgets' => implode(
                '',
                array_map(
                    function ($v, $k) use ($views, $intl, $zones) {
                        $k = (string)$k;
                        $hidden = (int)$v->getField('__hidden')->getValue();

                        $zone = ($v->getField('__zone')->getValue() ?? 'main') ?: 'main';
                        $dropdown = '<div ' .
                            'class="ui widget-zone teal icon compact mini right floated pointing dropdown button">' .
                            '<i class="th icon"></i>' .
                            '<div class="menu">';
                        foreach ($zones as $z) {
                            $dropdown .= '<div class="' . ($z === $zone ? 'selected' : '') . ' item">' . $z . '</div>';
                        }
                        $dropdown .= '</div></div>';

                        return '<div data-serialize="' . $k . '" ' .
                            ($k === 'widget_main' ? 'class="widget_main"' : '') . '>' .
                            '<button class="ui widget-remove red icon compact mini right floated button">' .
                            '<i class="close icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-toggle ' .
                                ($hidden ? 'orange' : 'teal') . ' icon compact mini right floated button">' .
                            '<i class="' . ($hidden ? 'eye slash' : 'eye') . ' icon"></i>' .
                            '</button>' .
                            $dropdown .
                            '<button class="ui widget-down teal icon compact mini right floated button">' .
                            '<i class="chevron down icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-up teal icon compact mini right floated button">' .
                            '<i class="chevron up icon"></i>' .
                            '</button>' .
                            '<span class="widget-title">' . $intl(preg_replace('(__\d+$)', '', $k)) . '</span>' .
                            $views->render('webadmin::form', ['form' => $v]) .
                            '</div>';
                    },
                    $forms,
                    array_keys($forms)
                )
            ),
            'settings' => $views->render('webadmin::form', [
                'form' => (clone $this->settingsForm)->populate($settings)
            ]),
            'permissions' => $views->render('webadmin::form', [
                'form' => (clone $this->permissionsForm)->populate($permissions)
            ]),
            'templates' => []
        ];
        foreach ($templates as $template) {
            $rslt['html']['templates'][$template['template']] = $views->render('webadmin::form', [
                'form' => $this->getTemplate(
                    $template['base'],
                    $content[$template['template']] ?? [],
                    [ 'id' => (int)$req->getQuery('id'), 'lang' => $req->getQuery('lang', 1, 'int') ]
                )
            ]);
        }
        return $res
            ->setBody(json_encode($rslt, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postRename(Request $req, Response $res): Response
    {
        try {
            $this->service->renameNode(
                (int)$req->getPost('id'),
                $req->getPost('lang', 1, 'int'),
                $req->getPost('title', '')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode("OK", JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postToggle(Request $req, Response $res): Response
    {
        try {
            if ((int)$req->getPost('hidden', '0')) {
                $this->service->hideNode(
                    (int)$req->getPost('id'),
                    $req->getPost('lang', 1, 'int')
                );
            } else {
                $this->service->showNode(
                    (int)$req->getPost('id'),
                    $req->getPost('lang', 1, 'int')
                );
            }
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode([], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function postSave(Request $req, Response $res): Response
    {
        try {
            $this->service->saveData(
                (int)$req->getPost('id'),
                $req->getPost('lang', 1, 'int'),
                $req->getPost(),
                (bool)$req->getPost('publish', 0, 'int'),
                (bool)$req->getPost('preview', 0, 'int')
            );
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res
            ->setBody(json_encode([], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }
    public function getPreview(Response $res, Url $url, Config $config): Response
    {
        try {
            $rslt = $this->service->nodeVersions(
                (int)$url->getSegment(3),
                (int)$url->getSegment(2),
                true
            );
            $token = null;
            if (!(int)$url->getSegment(4)) {
                $token = (new \vakata\jwt\JWT([
                    'i' => (int)$url->getSegment(3),
                    'v' => (int)$rslt[0]['version'],
                    'l' => (int)$url->getSegment(2)
                ]))
                    ->setExpiration('+30 minutes')
                    ->sign($config->get('SIGNATUREKEY'))
                    ->toString();
            } else {
                foreach ($rslt as $v) {
                    if ((int)$url->getSegment(4) === $v['version']) {
                        $token = (new \vakata\jwt\JWT([
                            'i' => (int)$url->getSegment(3),
                            'v' => (int)$v['version'],
                            'l' => (int)$url->getSegment(2)
                        ]))
                            ->setExpiration('+30 minutes')
                            ->sign($config->get('SIGNATUREKEY'))
                            ->toString();
                        break;
                    }
                }
            }
            if (!$token) {
                throw new \Exception();
            }
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        return $res->withHeader('Location', rtrim($config->get('PUBLIC_URL'), '/') . '/preview/' . $token);
    }

    public function postRedraw(Request $req, Response $res, Views $views, Intl $intl): Response
    {
        $post = [];
        foreach ($req->getPost() as $k => $v) {
            $post[(string)$k] = $v && $v[0] === '{' ? (json_decode($v, true) ?? []) : $v;
        }
        $id   = $req->getPost('id', 0, 'int');
        $lang = $req->getPost('lang', 1, 'int');
        try {
            $node = $this->service->getNode($id, $lang);
        } catch (PagesException $e) {
            return $res->withStatus(403);
        } catch (\Exception $e) {
            return $res
                ->withStatus(400)
                ->withHeader(
                    'X-Log',
                    'Exception: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine()
                );
        }
        $data = count($node->data) ? $node->data : [ 'id' => $id, 'lang' => $lang, 'content' => '' ];
        $settings = json_decode($data['settings'] ?? '', true) ?? [];
        $permissions = json_decode($data['permissions'] ?? '', true) ?? [];
        /* @phan-suppress-next-line PhanCoalescingAlwaysNull */
        $content = json_decode($data['content'] ?? '', true) ?? [];
        /* @phan-suppress-next-line PhanCoalescingAlwaysNull */
        $widgets = $content['widgets'] ?? [];
        unset($content['widgets']);
        $data = [
            'settings' => $views->render('webadmin::form', [
                'form' => (clone $this->settingsForm)
                    ->populate(array_merge($settings, $post['settings'] ?? []))
            ]),
            'permissions' => $views->render('webadmin::form', [
                'form' => (clone $this->permissionsForm)
                    ->populate(array_merge($permissions, $post['permissions'] ?? []))
            ]),
        ];

        $zones = [];
        foreach ($this->getMasterTemplates() as $template) {
            $data[$template['template']] = $views->render('webadmin::form', [
                'form' => $this->getTemplate(
                    $template['base'],
                    array_merge($content[$template['template']] ?? [], $post[$template['template']] ?? []),
                    [ 'id' => $id, 'lang' => $lang ]
                )
            ]);
            if ($post['template'] == $template['template']) {
                $zones = json_decode($template['zones'] ?? '[]', true);
            }
        }
        if (!is_array($zones)) {
            $zones = [];
        }
        $zones[] = 'main';
        $zones = array_unique($zones);

        $newWidgets = [];
        $widgetForms = $this->getWidgets();
        foreach ($post as $k => $v) {
            foreach ($widgetForms as $vv) {
                /** @psalm-suppress RedundantCast */
                if (strpos((string)$k, $vv) === 0) {
                    $newWidgets[$k] = $v;
                }
            }
        }
        $forms = $this->widgetsForms(
            array_merge($widgets, $newWidgets),
            [ 'id' => $id, 'lang' => $lang ]
        );
        $data = $data +
            array_combine(
                array_keys($forms),
                array_map(
                    function ($v, $k) use ($views, $intl, $zones) {
                        $k = (string)$k;
                        $hidden = (int)$v->getField('__hidden')->getValue();

                        $zone = ($v->getField('__zone')->getValue() ?? 'main') ?: 'main';
                        $dropdown = '<div ' .
                            'class="ui widget-zone teal icon compact mini right floated pointing dropdown button">' .
                            '<i class="th icon"></i>' .
                            '<div class="menu">';
                        foreach ($zones as $z) {
                            $dropdown .= '<div class="' . ($z === $zone ? 'selected' : '') . ' item">' . $z . '</div>';
                        }
                        $dropdown .= '</div></div>';

                        return '' .
                            '<button class="ui widget-remove red icon compact mini right floated button">' .
                            '<i class="close icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-toggle ' .
                                ($hidden ? 'orange' : 'teal') . ' icon compact mini right floated button">' .
                            '<i class="' . ($hidden ? 'eye slash' : 'eye') . ' icon"></i>' .
                            '</button>' .
                            $dropdown .
                            '<button class="ui widget-down teal icon compact mini right floated button">' .
                            '<i class="chevron down icon"></i>' .
                            '</button>' .
                            '<button class="ui widget-up teal icon compact mini right floated button">' .
                            '<i class="chevron up icon"></i>' .
                            '</button>' .
                            '<span class="widget-title">' . $intl(preg_replace('(__\d+$)', '', $k)) . '</span>' .
                            $views->render('webadmin::form', ['form' => $v]);
                    },
                    $forms,
                    array_keys($forms)
                )
            );
        return $res
            ->setBody(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))
            ->withHeader('Content-Type', 'application/json');
    }

    protected function getMasterTemplates(): array
    {
        return $this->service->templates();
    }

    public function getTemplates(): array
    {
        static $templates = [];
        if (count($templates)) {
            return $templates;
        }
        foreach ($this->app->modules() as $name => $data) {
            if (
                is_string($data['classname']) &&
                class_exists($data['classname']) &&
                method_exists($data['classname'], 'templates') &&
                is_callable([$data['classname'], 'templates'])
            ) {
                foreach (call_user_func([$data['classname'], 'templates']) as $template => $zones) {
                    $templates[$name . '__' . $template] = $zones;
                }
            }
        }
        return $templates;
    }
    public function getTemplate(string $name, array $data = [], array $context = []): Form
    {
        if (!array_key_exists($name, $this->getTemplates())) {
            return new Form();
        }
        $name = explode('__', $name, 2);
        $modules = $this->app->modules();
        return $this->app->di()->invoke(
            (string)$modules[$name[0]]['classname'],
            'template',
            [
                'name' => $name[1],
                'data' => $data,
                'context' => $context
            ]
        );
    }
    /**
     * @return array<string>
     */
    public function getWidgets(): array
    {
        static $widgets = [];
        if (count($widgets)) {
            return $widgets;
        }
        foreach ($this->app->modules() as $name => $data) {
            if (
                is_string($data['classname']) &&
                class_exists($data['classname']) &&
                method_exists($data['classname'], 'widgets') &&
                is_callable([$data['classname'], 'widgets'])
            ) {
                foreach (call_user_func([$data['classname'], 'widgets']) as $template) {
                    $widgets[] = 'widget_' . $name . '__' . $template;
                }
            }
        }
        return $widgets;
    }
    public function getWidget(string $name, array $data = [], array $context = []): Form
    {
        if (!in_array(preg_replace('(__\d+$)', '', $name), $this->getWidgets())) {
            return new Form();
        }
        $name = preg_replace('(^widget_)', '', $name);
        $name = explode('__', $name ?? '', 3);
        $modules = $this->app->modules();
        return $this->app->di()->invoke(
            (string)$modules[$name[0]]['classname'],
            'widget',
            [
                'name' => $name[1],
                'data' => $data,
                'context' => $context
            ]
        );
    }
    /**
     * @param array<string,mixed> $data
     * @return array<string,Form>
     */
    public function widgetsForms(array $data = [], array $context = []): array
    {
        $temp = [];
        foreach ($data as $k => $v) {
            $v = is_array($v) ? $v : (json_decode($v, true) ?? []);
            $temp[$k] = $this->getWidget((string)$k, $v, $context)
                ->addField(new Field('hidden', ['name' => '__hidden', 'value' => $v['__hidden'] ?? '0']))
                ->addField(new Field('hidden', ['name' => '__zone', 'value' => $v['__zone'] ?? 'main']));
        }
        $temp['widget_main'] = (new Form())
            ->setLayout(['widget_main'])
            ->addField(new Field('hidden', ['name' => '__hidden', 'value' => $data['widget_main']['__hidden'] ?? '0']))
            ->addField(new Field('hidden', ['name' => '__zone', 'value' => 'main' ]));
        return $temp;
    }

    /**
     * @param string $name
     * @param array<string,mixed> $data
     * @return Form
     */
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function template(string $name, array $data = [], array $context = []): Form
    {
        switch ($name) {
            case 'page':
                $form = (new Form())
                    ->addField(new Field('richtext', ['name' => 'content'], ['label' => '']))
                    ->setLayout([
                        ['content']
                    ]);
                break;
            case 'homepage':
                $form = (new Form())
                    ->addField(new Field('richtext', ['name' => 'content'], ['label' => '']));
                break;
            case 'search':
                $form = (new Form())
                    ->addField(
                        new Field('text', ['name' => 'perpage'], ['label' => 'pages.templates.search.perpage'])
                    );
                break;
            default:
                $form = new Form();
                break;
        }
        return $form->populate($data);
    }
    /**
     * @param string $name
     * @param array<string,mixed> $data
     * @return Form
     */
    /** @SuppressWarnings(PHPMD.UnusedFormalParameter) */
    public function widget(string $name, array $data, array $context = []): Form
    {
        switch ($name) {
            case 'richtext':
                return (new Form())
                    ->addField(
                        new Field('richtext', ['name' => 'richtext'], ['label' => ''])
                    )
                    ->populate($data);
            case 'text':
                return (new Form())
                    ->addField(
                        new Field('textarea', ['name' => 'textarea'], ['label' => ''])
                    )
                    ->populate($data);
            default:
                return new Form();
        }
    }

    public static function templates(): array
    {
        return [ 'page' => [], 'homepage' => [], 'search' => [] ];
    }
    public static function widgets(): array
    {
        return [ 'richtext', 'text' ];
    }
}
