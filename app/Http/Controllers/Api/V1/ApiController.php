<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApiController extends Controller
{
    use ApiResponses;

    protected $policyClass;

    public function include(string $relationship): bool
    {
        $param = request()->get('include', '');

        if (!isset($param)) {
            return false;
        }

        $includeValues = explode(',', strtolower($param));

        return in_array(strtolower($relationship), $includeValues);
    }

    // TODO: Read how to make a proper policies in Laravel 12
    public function isAble($ability, $targetModel)
    {
        if ($targetModel instanceof Ticket) {
            $gate = Gate::policy($targetModel::class, $this->policyClass);
        } else {
            $gate = Gate::policy($targetModel, $this->policyClass);
        }
        return $gate->authorize($ability, [$targetModel]);
    }
}
