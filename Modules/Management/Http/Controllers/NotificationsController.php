<?php

namespace Modules\Management\Http\Controllers;

use function auth;
use function back;
use function compact;
use function dd;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Notifications\Notification;
//use Illuminate\Notifications\DatabaseNotification as DbNotification;
use Illuminate\Routing\Controller;


class NotificationsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index(){
        $pageTitle      = 'Notifications';
        $notifications  = auth()->user()->notifications;

        return view('management::notifications.index',compact(['notifications','pageTitle']));
    }

    public function readNotification(Request $request, $notification_id)
    {
        $isRead = false;
        $notification = auth()->user()->unreadNotifications()->find($notification_id);

        if($notification){
            $notification->markAsRead();
            $isRead = true;
        }
        if($request->ajax()){
            return \response()->json(['isRead'=>$isRead]);
        }
        return back();
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function readAllNotifications(Request $request)
    {
        auth()->user()->unreadNotifications->markAsRead();
        if($request->ajax()){
            return \response()->json(['isRead'=>true]);
        }
        return back();
    }

}
