<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CertificateController extends Controller
{
    public function show(Request $request, Certificate $certificate): View|Response
    {
        abort_unless($request->user()?->getKey() === $certificate->user_id, 403);

        $certificate->load([
            'user:id,name',
            'course:id,title,slug,instructor_id',
            'course.instructor:id,name',
        ]);

        return view('certificates.show', [
            'certificate' => $certificate,
        ]);
    }
}
