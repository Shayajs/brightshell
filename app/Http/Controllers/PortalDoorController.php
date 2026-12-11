<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\PortalDoors;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PortalDoorController extends Controller
{
    public function __invoke(Request $request): View|Response
    {
        $route = $request->route();
        $key = $route === null ? '' : (string) ($route->parameter('door') ?: ($route->defaults['door'] ?? ''));
        if (! PortalDoors::has($key)) {
            abort(404);
        }

        $user = $request->user();
        if ($user instanceof User && PortalDoors::allows($user, $key)) {
            $dashboard = PortalDoors::dashboard($key);
            if ($dashboard !== null) {
                [$class, $method] = $dashboard;
                $result = app()->call([app($class), $method]);

                if ($result instanceof View || $result instanceof Response) {
                    return $result;
                }
            }
        }

        return view('portals.door', PortalDoors::viewData(
            $user instanceof User ? $user : null,
            $key,
        ));
    }
}
