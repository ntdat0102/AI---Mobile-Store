<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\Product;

class ChatbotController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::where('user_id', auth()->id())
            ->orderBy('created_at', 'asc')
            ->get();
            
        return view('user.chatbot.chatbot', compact('messages'));
    }

    public function getRecommendation(Request $request)
    {
        $message = $request->input('message');
        
        // Lưu tin nhắn của user
        ChatMessage::create([
            'user_id' => auth()->id(),
            'message' => $message,
            'is_user' => true
        ]);

        // Xử lý tin nhắn và tìm sản phẩm phù hợp
        $products = Product::where('name', 'like', '%' . $message . '%')
            ->orWhere('description', 'like', '%' . $message . '%')
            ->take(3)
            ->get();

        $response = '';
        if ($products->count() > 0) {
            $response = 'Tôi tìm thấy một số sản phẩm phù hợp với yêu cầu của bạn:';
        } else {
            $response = 'Xin lỗi, tôi không tìm thấy sản phẩm phù hợp. Bạn có thể thử tìm kiếm với từ khóa khác.';
        }

        // Lưu phản hồi của bot
        ChatMessage::create([
            'user_id' => auth()->id(),
            'message' => $response,
            'is_user' => false
        ]);

        return response()->json([
            'message' => $response,
            'recommendations' => $products->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image
                ];
            })
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'is_user' => 'required|boolean'
        ]);

        $message = ChatMessage::create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'is_user' => $request->is_user
        ]);

        return response()->json($message);
    }
} 