<?php

namespace Modules\Auth\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Modules\Auth\Enums\ContactType;
use Modules\Auth\Enums\VerificationActionType;
use Modules\Auth\Http\Requests\SendVerificationRequest;
use Modules\Auth\Services\VerificationService;

class VerificationController extends Controller {

    public function __construct(private VerificationService $service){}



    public function sendVerificationCode(SendVerificationRequest $request) {
        $request->validated();

        $code = $this->service->generateCode(
            $request->contactType,
            $request->input('contact'),
            $request->actionType
        );

        $responseStatus = false;

        if ($request->contactType == ContactType::EMAIL)
        {
            $responseStatus = $this->service->sendCodeAsEmail($request , $code);
        }
        elseif($request->contactType == ContactType::PHONE)
        {
            $responseStatus = $this->service->sendCodeAsSMS($request , $code);
        }

        if ($responseStatus)
        {
            return response()->json([
                'message' => 'verification code send successfully'
            ]);
        }
        else{
            return  response()->json([
                'message' => 'verification code send failed'
            ]);
        }
    }
}
