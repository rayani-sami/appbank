<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MessageChatbot extends Model
{
    protected $fillable = ['session_id','message_user','reponse_bot','ip_address'];
    protected $table = 'messages_chatbot';
}
