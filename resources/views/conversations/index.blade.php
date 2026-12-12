@php
    $dashboard = true;
 
@endphp

@extends('auth.help')
@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
        <style>
        .more{
        
              -webkit-user-select: none; /* Safari */
  -ms-user-select: none; /* IE 10 and IE 11 */
  user-select: none; /* Standard syntax */
        }
        .more-menue{
              display:none;
              -webkit-user-select: none; /* Safari */
  -ms-user-select: none; /* IE 10 and IE 11 */
  user-select: none; /* Standard syntax */
        }
          .more:hover> .more-menue{
            display:block;
        }
.all-conversations{
    font-size: 22px;
}

body{
    background-color: #f4f7f6;
    margin-top:20px;
}
.card {
    background: #fff;
    transition: .5s;
    border: 0;
    margin-bottom: 30px;
    border-radius: .55rem;
    position: relative;
    width: 100%;
    box-shadow: 0 1px 2px 0 rgb(0 0 0 / 10%);
}
.chat-app .people-list {
    width: 280px;
    position: absolute;
    left: 0;
    top: 0;
    padding: 20px;
    z-index: 7
}

.chat-app .chat {

    border-left: 1px solid #eaeaea
}

.people-list {
    -moz-transition: .5s;
    -o-transition: .5s;
    -webkit-transition: .5s;
    transition: .5s
}

.people-list .chat-list li {
    padding: 10px 15px;
    list-style: none;
    border-radius: 3px
}

.people-list .chat-list li:hover {
    background: #efefef;
    cursor: pointer
}

.people-list .chat-list li.active {
    background: #efefef
}

.people-list .chat-list li .name {
    font-size: 15px
}

.people-list .chat-list img {
    width: 45px;
    border-radius: 50%
}

.people-list img {
    float: left;
    border-radius: 50%
}

.people-list .about {
    float: left;
    padding-left: 8px
}

.people-list .status {
    color: #999;
    font-size: 13px
}

.chat .chat-header {
    padding: 15px 20px;
    border-bottom: 2px solid #f4f7f6
}

.chat .chat-header img {
    float: left;
    border-radius: 40px;
    width: 40px
}

.chat .chat-header .chat-about {
    float: left;
    padding-left: 10px
}

.chat .chat-history {
    padding: 20px;
    border-bottom: 2px solid #fff
}

.chat .chat-history ul {
    padding: 0
}

.chat .chat-history ul li {
    list-style: none;
    margin-bottom: 30px
}

.chat .chat-history ul li:last-child {
    margin-bottom: 0px
}

.chat .chat-history .message-data {
    margin-bottom: 15px
}

.chat .chat-history .message-data img {
    border-radius: 40px;
    width: 40px
}

.chat .chat-history .message-data-time {
    color: #434651;
    padding-left: 6px
}

.chat .chat-history .message {
    color: #444;
    padding: 18px 20px;
    line-height: 26px;
    font-size: 16px;
    border-radius: 7px;
    display: inline-block;
    position: relative
}

.chat .chat-history .message:after {
    bottom: 100%;
    left: 7%;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
    border-bottom-color: #fff;
    border-width: 10px;
    margin-left: -10px
}

.chat .chat-history .my-message {
    background: #efefef
}

.chat .chat-history .my-message:after {
    bottom: 100%;
    left: 30px;
    border: solid transparent;
    content: " ";
    height: 0;
    width: 0;
    position: absolute;
    pointer-events: none;
    border-bottom-color: #efefef;
    border-width: 10px;
    margin-left: -10px
}

.chat .chat-history .other-message {
    background: #e8f1f3;
    text-align: right
}

.chat .chat-history .other-message:after {
    border-bottom-color: #e8f1f3;
    left: 93%
}

.chat .chat-message {
    padding: 20px
}

.online,
.offline,
.me {
    margin-right: 2px;
    font-size: 8px;
    vertical-align: middle
}

.online {
    color: #86c541
}

.offline {
    color: #e47297
}

.me {
    color: #1d8ecd
}

.float-right {
    float: right
}

.clearfix:after {
    visibility: hidden;
    display: block;
    font-size: 0;
    content: " ";
    clear: both;
    height: 0
}

@media only screen and (max-width: 767px) {
    .chat-app .people-list {
        height: 465px;
        width: 100%;
        overflow-x: auto;
        background: #fff;
        left: -400px;
        display: none
    }
    .chat-app .people-list.open {
        left: 0
    }
    .chat-app .chat {
        margin: 0
    }
    .chat-app .chat .chat-header {
        border-radius: 0.55rem 0.55rem 0 0
    }
    .chat-app .chat-history {
        height: 300px;
        overflow-x: auto
    }
}

@media only screen and (min-width: 768px) and (max-width: 992px) {
    .chat-app .chat-list {
        height: 650px;
        overflow-x: auto
    }
    .chat-app .chat-history {
        height: 600px;
        overflow-x: auto
    }
}

@media only screen and (min-device-width: 768px) and (max-device-width: 1024px) and (orientation: landscape) and (-webkit-min-device-pixel-ratio: 1) {
    .chat-app .chat-list {
        height: 480px;
        overflow-x: auto
    }
    .chat-app .chat-history {
        height: calc(100vh - 350px);
        overflow-x: auto
    }
}
.chat .chat-history .other-message{
    background:#00eded
}
    </style>
@endsection
@section('main-content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

  

        <div class="row justify-content-center pt-5">
            <div class="col-lg-6 ">
                <div class="card py-0 my-0 chat-app">
                  
                    <div class="chat">
                      
                        <div class="chat-history">
                            <ul id="message-area" class="m-b-0" style="height: 400px; overflow-y:auto">
                                @foreach ($conversations as $conversation)
                                   @if($conversation->receiver_id)
                                    <li class="clearfix">
                                        <div class="message-data">
                                            <span class="message-data-time">{{ \Carbon\Carbon::create($conversation->created_at)->format('h:i a, Y') }}</span>
                                        </div>
                                        <div class="message my-message">{{ $conversation->message }}</div>                                    
                                    </li>  
                                    @else
                                      <li class="clearfix">
                                    <div class="message-data text-right">
                                        <span class="message-data-time mr-2">{{ \Carbon\Carbon::create($conversation->created_at)->format('h:i a, Y') }}</span>
                                    </div>
                                    <div class="message other-message float-right">{{ $conversation->message }}</div>
                                </li>
                                    @endif
                                @endforeach
                              
                                                           
                             
                            </ul>
                        </div>
                        <div class="chat-message clearfix">
                            <div class="input-group mb-0">
                                <div class="input-group-prepend">
                                    <span id="send-btn" class="input-group-text" style="cursor: pointer"><i class="fa fa-send"></i></span>
                                </div>
                                @php
                                     $random = substr(md5(mt_rand()), 0, 15);
                                     if (isset($_SESSION["user_id"])) {
                                        $user_id=$_SESSION["user_id"];
                                     }else{
                                        $_SESSION["user_id"]=$random;
                                        $user_id=$_SESSION["user_id"];
                                     }
                                @endphp
                                <input hidden type="text" id="sender_id" value="{{$user_id }}">

                                <input id="text-message" type="text" class="form-control text-dark" placeholder="Enter text here...">                                    
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
   @php
    
   @endphp
@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    
    <script>
        
        $(document).ready(function() {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });

        const area=document.getElementById('message-area')
       area.scroll({ top: area.scrollHeight, behavior: 'smooth' });

        document.getElementById('send-btn').addEventListener('click',function(){
            sendData()
        })
        document.getElementById('text-message').addEventListener('keydown',function(e){
           if(e.key=='Enter'){
            sendData()
           }
        })

        function sendData(){
            let message=document.getElementById('text-message').value
            let sender_id=document.getElementById('sender_id').value

            const message_area=document.getElementById('message-area')
           let html=`<li class="clearfix">
                                <div class="message-data text-right">
                                    <span class="message-data-time">{{ \Carbon\Carbon::now()->format('h:i a, Y') }}</span>
                                </div>
                                <div class="message other-message float-right">${message}</div>
                            </li>`;
           message_area.innerHTML+=html;

           message_area.scroll({ top: message_area.scrollHeight, behavior: 'smooth' });
           document.getElementById('text-message').value=''
            $.ajax({
           type:'POST',
           url:"{{ route('conversation.store') }}",
           data:{message:message, sender_id:sender_id},
           success:function(data){
             console.log(data)
           }
        });

        }
    </script>
@endsection
