# WEBADMIN

A framework for building various systems. The following components are included:

- authentication (including 2-factor authentication)
- permissions & groups and user management
- logging
- profile management
- dashboard
- upload handling using different providers (database, file, s3, gcs)
- CMS modules for deploying a site with pages, news and galleries modules preloaded
- forum modules for authenticated user discussions
- messaging system

## Installation

1. Create an empty repository
1. Clone your empty repository using ```git clone ...```
1. Add an upstream repo: ```git remote add upstream THIS_REPO``` 
1. Configure git to prevent accidental pushes: ```git remote set-url upstream --push "NO"``` 
1. Get the current state: ```git pull upstream master``` (run this to update any changes)

## Starting

There are a few options for actually running the system.

1. Running on the local machine with a preinstalled software (web server, php, database):
    - run ```composer install``` in the root of the project - this will install server side dependencies
    - run ```composer setup``` in the root of the project - this will finish your config file and prompt you for a database config and populate the database
    - the system will be available as configured on your machine (probably https://127.0.0.1/path-relative-to-webroot/public/)
1. Running in a container:
    - run ```docker run --rm --interactive --tty --volume $PWD:/app vakata/frontend composer -d /app docker``` to install dependencies
    - go to the docker folder ```cd docker```
    - run ```docker compose -f compose.yml -f compose.postgres.yml up```
    - the system will be available on http://127.0.0.1:8080/
    - refer to ./docker/README.md for more options (using another database container, or a database on the host, as well as using different caching and storage providers, and scaling options with load balancing)
1. Running a minimal web server (this only requires PHP to be available on your system):
    - run ```php ./tools/download.php```
    - run ```php ./tools/composer.phar install```
    - run ```php ./tools/composer.phar setup``` in the root of the project - this will finish your config file and prompt you for a database config and populate the database - use the ```sqlite``` option (specify ```db.sqlite``` as filename).
    - run ```php -S 127.0.0.1:8000 -t ./public router.php```
    - the system will be available on http://127.0.0.1:8000/

## Verification

Using the system ```<URL>``` obtained from the starting section:

1. Open ```<URL>/statuschecker.php``` in your browser to check that the system is configured properly and that all server requirements are met (not necessary when running in a container, as the containers are preconfigred with all required dependencies). If the check fails - make sure to follow the instructions and install or enable missing components and extensions.
1. Open ```<URL>``` in any modern browser. The default credentials are: admin:admin and will require changing when first logging in.

## Architecture

The system's entrypoint is ```public/index.php``` (the webroot should be configured accordingly). The system is composed of a middleware stack - the client request passes through the middleware stack. Each middleware can modify the request and pass it on or short cicruit the execution and return a response. The response passes back up through the middleware stack and is then emitted to the client. 

The ```core\App``` class is responsible for building the middleware stack according to the system configuration. The configuration variables are all set in the ```.env``` file (and optionally cached in ```.env.php```), with the defaults listed in the ```App``` class. If ```DB_CONFIG``` is enabled most config variables can be overridden by values set in the ```config``` table in the database (there is a GUI module for that as well).

The middleware stack is composed of various compatibility, imrpovement or functional layers. Useful information is attached as attributes to the request object. The final layer is the system "core" which will only be executed if the all of the above layers allow the request to pass through. This final layer acts as a router, which sends the client request to the appropriate module of the system. 

Modules usually consist of a layer that handles the HTTP layer (a "controller"), a layer that handles business logic and data (a "service" or "model"), and several templates (a.k.a "views"). Modules are added to the ```modules``` table and can be disabled by the user. Each module has a unique slug defined in that table, if the user's request matches the slug the request will be sent to the module's controller (also defined as a classname in the same table). Additional path segments can be used to find a method inside the controller. For example: GET /sample/test will result in instantiating the sample class and the invoking ```getTest``` on the instance. If no path segments are available ```getIndex``` will be invoked. Any dependencies required by the constructor or method itself will be resolved by the ```Core``` using a dependency injector.

For example:
```php

# app/classes/someclient/modules/sample/Sample.php

declare(strict_types=1);

namespace someclient\modules\sample;

use vakata\http\Response as Response;
use vakata\http\Uri as Url;
use League\Plates\Engine as Views;
use vakata\config\Config;
use vakata\user\User;
use vakata\user\UserManagementInterface as UMI;

class Sample
{
    protected Views $views;
    public function __construct(Views $views)
    {
        if (!$views->getFolders()->exists('sample')) {
            $views->addFolder('sample', __DIR__ . '/views');
        }
        $this->views = $views;
    }

    public function index(Request $res, User $user): Response
    {
        return new Response(
            200,
            $this->views->render(
                'sample::greeting',
                [
                    'name' => $user->name
                ]
            )
        )
    }
}

# app/classes/someclient/modules/sample/views/greeting.php
Hello, <?= $this->e($name) ?>

```

Whether or not a user is allowed to access a given module is controlled by permissions and groups. Each module has its own permission with its name, and can define additional permissions by defining a static ```permissions``` method returning an array of strings. The system's administrator can decide which permissions are required (for example the profile module may not require a permission). Permissions are bundled into groups, and each user is assigned one or multiple groups. The user has all the permissions of the groups he/she belongs to. Accessing a module is always checked by the system and each module can also check for a given permission by injecting the ```User``` object and calling ```$user->hasPermission("sample-permission")```

The system contains a special abstract module for quickly building CRUD modules - it covers listing, creating, editing, deleting of records, as well as searches and filtering. Here is all the code neccessary to create a CRUD module for a database table named ```sample```:
```php

# app/classes/someclient/modules/samplecrud/SampleController.php

declare(strict_types=1);

namespace someclient\modules\samplecrud;

use webadmin\modules\common\crud\CRUDController;
use vakata\http\Request;
use vakata\http\Response;
use League\Plates\Engine as Views;

class SampleController extends CRUDController
{
    public function __construct(Request $request, Response $response, Views $views, SampleService $service)
    {
        parent::__construct($request, $response, $views, $service);
    }
}

# app/classes/someclient/modules/samplecrud/SampleService.php

declare(strict_types=1);

namespace someclient\modules\samplecrud;

use webadmin\modules\common\crud\CRUDService;

class SampleService extends CRUDService
{
}

```

The table name can be supplied as well (no need to name the module after the table). Among the most commonly overridden methods are ```getTable```, ```getForm``` (or the more concrete ```getUpdateForm```, ```getCreateForm```, ...). Look at the codebase for samples on how to change layout, fields, columns, etc for CRUD modules.

For the above examples to work make sure to modify ```composer.json``` and specify how classes in the ```someclient``` namespace are loaded. Also invoke ```composer dump-autoload``` after adding new classes.

## Development tools

1. Run ```composer tools``` once to install all needed development tools
1. Adhere to PSR-12
1. Remember to ```composer dump-autoload``` when pulling from the remote as the system uses an authoritative classmap. This also applies to adding your own classes - dump the autoloader to make them available.
1. Run ```composer test``` to run static analysis, coding style checks (PSR-12) and all configured tests on your installation BEFORE pushing to the repository
1. Feel free to add a ```pre-commit``` or ```pre-push``` hook by adding an executable file with the corresponding name in the ```.git/hooks``` folder. The file should invoke ```composer analyze``` (static and style analysis without unit tests) or ```composer test``` (static and style analysis with unit tests). For example:
```sh
#!/bin/sh
composer test
```

## Deploy

1. Make sure DEBUG is set to FALSE in the .env file
1. Set STATUS_CHECKER_USER and STATUS_CHECKER_PASS in the .env file
1. Change SIGNATUREKEY and ENCRYPTIONKEY to new values (32 symbols)
1. Optionally encrypt the passwords in the database using ```scripts/run.php passwords:encrypt```
1. Make sure ASSETCACHE, LANGCACHE and ENVCACHE are all set to TRUE in the .env file and run ```scripts/run.php cache:env``` and ```scripts/run.php cache:langs``` to skip parsing the .env and translation files on each request

## Notes on config & performance

```
# minimal
DATABASE      = "postgre://postgres:postgres@127.0.0.1/webadmin?schema=public&persist=1"
SIGNATUREKEY  = "00000000000000000000000000000000"
ENCRYPTIONKEY = "00000000000000000000000000000000"

# performance (also needed for horizontal scaling)
DEBUG           = false
TRANSLATIONS    = false
ENVCACHE        = true
LANGCACHE       = true
ASSETCACHE      = true
STORAGE_REQ     = ""
CACHE           = "memcached"
STORAGE_CACHE   = "127.0.0.1:11211"
STORAGE_SESSION = "CACHE"
# also make sure to use pgbouncer if using postgreSQL

# horizontal scaling
STORAGE_UPLOADS = "DATABASE"
STORAGE_MAIL    = "DATABASE"
# the paths STORAGE_LOG STORAGE_TMP and SENDFILE need to be accessible to all nodes
# SENDFILE      = "nginx:/shared/sendfile"
# STORAGE_LOG   = "/shared/log"
# STORAGE_TMP   = "/shared/tmp"
```

## Conventions

Use utf-8 without BOM for all files. Also make sure to use LF (instead of CRLF), use 4 spaces for indentation (not tabs), and all the rest of the PSR-12 standard. Adhere to the Development section of this file - run ```composer test``` and correct any errors before pushing any changes.
