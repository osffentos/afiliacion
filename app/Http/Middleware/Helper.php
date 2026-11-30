<?

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Helper extends Controller {

    static function ip($request) {

        dd($request->ip());
    }
}

