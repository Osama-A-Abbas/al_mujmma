<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\General\Chatbot\ChatbotService;


class ChatbotController extends Controller
{
    protected $chatbotService;

    // public function __construct(ChatbotService $chatbotService,) {

    //     $this->chatbotService = $chatbotService;
    // }

    /**
     * Get chatbot response for the authenticated user.
     */
    public function getResponse(Request $request)
    {
        return $this->chatbotService->getChatbotResponse($request);

    }
}
