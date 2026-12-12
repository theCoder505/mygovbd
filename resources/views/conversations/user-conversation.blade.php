

@php
    $dashboard = true;
@endphp

@extends('layouts.app')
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


body{margin-top:20px;}

.chat-online {
    color: #34ce57
}

.chat-offline {
    color: #e4606d
}

.chat-messages {
    display: flex;
    flex-direction: column;
    max-height: 800px;
    overflow-y: scroll
}

.chat-message-left,
.chat-message-right {
    display: flex;
    flex-shrink: 0
}

.chat-message-left {
    margin-right: auto
}

.chat-message-right {
    flex-direction: row-reverse;
    margin-left: auto
}
.py-3 {
    padding-top: 1rem!important;
    padding-bottom: 1rem!important;
}
.px-4 {
    padding-right: 1.5rem!important;
    padding-left: 1.5rem!important;
}
.flex-grow-0 {
    flex-grow: 0!important;
}
.border-top {
    border-top: 1px solid #dee2e6!important;
}
    </style>
@endsection
@section('main-content')
<link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />

<div class="container">

<main class="content">
    <div class="container p-0">

		<h1 class="h3 mb-3">Messages</h1>

		<div class="card">
			<div class="row g-0 mb-5">
				<div class="col-12 col-lg-5 col-xl-3 border-right">

                @foreach ($users as $item)
                    @php
                    $is_message=$item->sender->count();
                @endphp
					<a href="{{ route('conversation.user',$item->user_id) }}" class="list-group-item list-group-item-action border-0 {{ $item->user_id==$id?'active':'' }}">
						<div class="d-flex align-items-start">
							<img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="Jennifer Chang" width="40" height="40">
							<div class="flex-grow-1 ml-3">
                                <div style="{{ $is_message>0?'font-weight:bold;color:black':'' }}" class="name">{{ $item->user_id }}</div>

                                @if($is_message>0)
                                <div style="{{ $is_message>0?'font-weight:bold;color:black':'' }}"  class="status"> New message available</div>
                                @endif
							</div>
						</div>
					</a>
                    @endforeach
					<hr class="d-block d-lg-none mt-1 mb-0">
				</div>
				<div class="col-12 col-lg-7 col-xl-9">
				

					<div class="position-relative">
						<div id="message-area" class="chat-messages p-4">

                         @foreach ($conversations as $conversation)
                         @if($conversation->sender_id)
                         <div class="chat-message-left pb-4">
                            <div>
                                <img src="https://bootdey.com/img/Content/avatar/avatar3.png" class="rounded-circle mr-1" alt="Sharon Lessman" width="40" height="40">
                                <div class="text-muted small text-nowrap mt-2">{{  \Carbon\Carbon::create($conversation->created_at)->format('h:i a, Y') }}</div>
                            </div>
                            <div class="flex-shrink-1 bg-light rounded py-2 px-3 ml-3">
                                <div class="font-weight-bold mb-1">{{ $conversation->sender_id }}</div>
                                {{  $conversation->message  }}
                            </div>
                        </div>
                            @else
							
							<div class="chat-message-right pb-4">
								<div>
									<img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle mr-1" alt="Chris Wood" width="40" height="40">
									<div class="text-muted small text-nowrap mt-2">{{  \Carbon\Carbon::create($conversation->created_at)->format('h:i a, Y') }}</div>
								</div>
								<div class="flex-shrink-1 bg-light rounded py-2 px-3 mr-3">
									<div class="font-weight-bold mb-1">You</div>
									{{ $conversation->message }}
								</div>
							</div>
                            @endif
                            @endforeach
						</div>
					</div>

					<div class="flex-grow-0 py-3 px-4 border-top">
						<div class="input-group">
                            <input hidden type="text" id="receiver_id" value="{{ $current_user->user_id }}">

							<input id="text-message" type="text" class="form-control text-dark" placeholder="Type your message">
							<button id="send-btn" class="btn btn-primary">Send</button>
						</div>
					</div>

				</div>
			</div>
		</div>
	</div>
</main>
</div>


@endsection
@section('javascript')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script>
      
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
            let receiver_id=document.getElementById('receiver_id').value

            const message_area=document.getElementById('message-area')
           let html=`
           <div class="chat-message-right pb-4">
								<div>
									<img src="https://bootdey.com/img/Content/avatar/avatar1.png" class="rounded-circle mr-1" alt="Chris Wood" width="40" height="40">
									<div class="text-muted small text-nowrap mt-2">{{ \Carbon\Carbon::now()->format('h:i a, Y') }}</div>
								</div>
								<div class="flex-shrink-1 bg-light rounded py-2 px-3 mr-3">
									<div class="font-weight-bold mb-1">You</div>
									${message}
								</div>
							</div>`;
           message_area.innerHTML+=html;

           message_area.scroll({ top: message_area.scrollHeight, behavior: 'smooth' });
           document.getElementById('text-message').value=''
            $.ajax({
           type:'POST',
           url:"{{ route('conversation.admin.store') }}",
           data:{message:message, receiver_id:receiver_id},
           success:function(data){
             console.log(data)
           }
        });

        }
    </script>
@endsection
