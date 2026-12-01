@php
    $setting = DB::table('settings')->get();
  
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Video Meet Join</title>
  <link rel="icon" href="{{$setting[8]->value}}/{{$setting[6]->value}}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet" />
  <link rel="stylesheet" href="{{url('/')}}/assets/css/style.css?v1.1" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/peerjs@1.4.7/dist/peerjs.min.js"></script>
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  <style>
  video
  {
      border-radius: 10px;
  }
  .v-none
  {
      visibility: hidden !important;
  }
  .c-none
  {
      cursor: not-allowed !important;
  }
  .h_20vh
  {
      height: 40vh !important;
  }
    .left-area img
    {
      max-height: 400px;
    }
    .left-area video
    {
      max-height: 400px;
        width: 100%;
        object-fit: fill;
    }
    .left-area span
    {
      color: white;
      font-weight: 600;
      cursor: pointer;
    }
    .right-area span
    {
      
      cursor: pointer;
    }
    .right-area  .side-content video
    {
        width:100%;
        height:100%;
    }
    .hidden {
      display: none;
    }
    .middle-icons span i,
    .end-icons span i {
      color: #ffffff;
      margin-top: 10px;
      font-size: 2rem;
    }
    .middle-icons span {
    background: #535353;
    display: inline-block;
    width: 57px;
    height: 53px;
    border-radius: 50%;
    text-align: center;
    margin: 1px 6px;
}
.middle-icons span i:hover, .end-icons span i:hover {
    scale: 1.2;
    transition: 1s;
}
.end-icons span {
    display: initial;
    width: fit-content;
    height: fit-content;
    padding: 10px;
}
i.fa.fa-clone {
    color: transparent;
    -webkit-text-stroke-width: 1px;
    -webkit-text-stroke-color: white;
    transform: rotate(180deg);
   
}
.side-content span {
    color: #ffffff;
    font-family: "Poppins";
    font-size: 14px;
    position: absolute;
    z-index: 1;
    bottom: 8px;
    left: 0.3rem;
}
  </style>
  <style>
      .chat-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        /* Chatbox Container */
        .chatbox {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 300px;
            height: 400px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
            display: none;
            flex-direction: column;
            overflow: hidden;
        }

        /* Chatbox Header */
        .chatbox-header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            right: 10px;
            top: 5px;
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        /* Chatbox Body */
        .chatbox-body {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            background: #f1f1f1;
        }

        .message {
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            max-width: 80%;
        }

        .admin-message {
            background: #007bff;
            color: white;
            align-self: flex-start;
        }

        .user-message {
            background: #28a745;
            color: white;
            align-self: flex-end;
            text-align: right;
        }

        /* Chatbox Footer */
        .chatbox-footer {
            display: flex;
            padding: 10px;
            background: #ddd;
        }

        .chatbox-footer input {
            flex: 1;
            padding: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .chatbox-footer button {
            margin-left: 5px;
            padding: 5px 10px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        #permissionPopup {
            display: none; 
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
            text-align: center;
            border-radius: 10px;
            z-index: 1000;
            font-weight: 500;
        }
        #overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        #instructions {
            font-size: 14px;
            color: red;
        }
        .p_col {
            align-items: center;
            justify-content: center;
            height: 40vh;
            background-color: #6f6c63;
            display: flex;
            border: 1px solid white;
            border-radius: 15px;
        }
        .profile-icon {
            width: 80px;
            height: 80px;
            background-color: red;
            color: white;
            font-size: 36px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-transform: uppercase;
            border: 1px solid;
        }
        .mess_count {
            position: absolute;
            font-size: 30px;
            right: 8rem;
            bottom: 5.2rem;
            color: #ffffff;
            font-weight: 600;
        }
        @media only screen and (max-width: 600px) {
          .p_col {
            height: 40vh;
          }
          .left-area video {
                height: 44vh !important;
                max-height: 45vh !important;
            }
          .my_cus_ht
            {
                position: absolute;
                height: 20vh;
                bottom: 110px;
            }
            .middle-icons
            {
                position: absolute;
                bottom: 20px;
            }
            .chat_ic
            {
                position: absolute;
                bottom: 110px;
                right: 15px;
            }
            .mess_count
            {
                position: absolute;
                font-size: 30px;
                right: -7px;
                bottom: 11px;
                color: #ffffff;
                font-weight: 600;
            }
        }
        .hand-up-animation {
            animation: handUp 1s ease-in-out forwards;
        }

        /* Keyframes for hand up animation */
        @keyframes handUp {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(-50px);
            }
        }
        
  </style>
</head>

<body>
  <div class="container pt-4">

    <h6 style="text-align: center;" class="text-white d-none" id="myname">Custom Peer ID Video Meeting</h1>
    <h6 style="text-align: center;" class="text-white" id="t_remote">Class not started by host</h1>
    <div class="container presenting-container">
      <div class="presenting">
        <span class="smallImg bg-white" style="    padding: 2px 10px;    font-weight: 700;">{{substr(Session::get('user')->name,0,1)}}</span>
        <h3 class="blink-soft pr1">{{Session::get('user')->name}}  </h3>
      </div>
    </div>
    <!-- content -->
    <div class="container content-container">
      <div class="row">
        <div class="col-lg-8 col-12  left-area" id="videos_left">
          
        </div>
        <div class="col-lg-4 col-12 right-area">
          <div class="row mb-4" id="videos2">
            <div class="col-12 mb-4 ">
              <div class="side-content my_cus_ht">
                <div class="profile-icon profile-my d-none">{{substr(Session::get('user')->name,0,1)}}</div>
                <video id="local-video" autoplay muted></video>
                <span class="lsp1">My Video</span>
              </div>
            </div>
            
          </div>
          
        </div>
      </div>
    </div>
    <!-- footer -->
    <div class="container mt-1">
      <div class="footer-content d-flex justify-content-between">
        <h2 class="v-none">Class Meeting</h2>
        <div class="middle-icons" id="controls">
            <div id="initialize-section">
              <input type="text" id="peer-id" placeholder="Enter your Name" class="d-none">
              <button class="btn btn-primary" id="initialize-btn">Start</button>
            </div>
            <div id="join-section" class="hidden1">
              <input type="text" id="remote-id" placeholder="Enter Remote Peer ID">
              <!--<span id="connect-btn1" class="bg-success">-->
              <!--  <i class="fa fa-phone" aria-hidden="true"></i>-->
              <!--</span>-->
              <span id="mute-btn" title="Microphone On/Off">
                <i class="fa fa-microphone mic" aria-hidden="true"></i>
              </span>
              <span id="video-btn" title="Video On/off">
                <i class="fa fa-video-camera cam"  aria-hidden="true"></i>
              </span>
              <span class="d-none">
                <i class="fa fa-cc" aria-hidden="true"></i>
              </span>
              <span class="after_join">
                <i class="fa fa-hand-paper-o handUpIcon" aria-hidden="true"></i>
              </span>
              <span id="shareScreen" title="Share Screen" class="after_join1 d-none">
                <i class="fa fa-caret-square-o-up" aria-hidden="true"></i>
              </span>
              <span class="d-none">
                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
              </span>
              <span id="call-cut" title="End Meeting" class="bg-danger after_join">
                <i class="fa fa-phone ph1" aria-hidden="true"></i>
              </span>
              <span id="ddddd" title="End Meeting" class="d-none">
                <i class="fa fa-phone" aria-hidden="true"></i>
              </span>
            </div>
            <div style=" text-align: center; padding: 10px;">
                <button class="btn btn-success d-none" id="connect-btn" style="font-size:1.4rem;" disabled="disabled">Please wait</button>
            </div>
        </div>
        <div class="end-icons after_join v-none1">
          <span class="d-none">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
          </span>
          <span class="d-none">
            <i class="fa fa-users" aria-hidden="true"></i>
          </span>
          <span onclick="toggleChat()" class="chat_ic">
              <span class="mess_count d-none">0</span>
            <i class="fa fa-commenting-o" aria-hidden="true"></i>
          </span>
          <span onclick="copyFunction()" class="d-none">
            <i class="fa fa-clone" aria-hidden="true"></i>
          </span>
          </div>
        </div>
        
      </div>
    </div>
  </div>
  <div class="chatbox" id="chatbox">
        <div class="chatbox-header">
            Live Chat
            <button class="close-btn" onclick="toggleChat()">×</button>
        </div>
        <div class="chatbox-body" id="chatBox">
            
        </div>
        <div class="chatbox-footer">
            <input type="text" id="messageBox" placeholder="Type a message...">
            <button id="sendMessage">Send</button>
        </div>
    </div>
    <div id="overlay"></div>
    <div id="permissionPopup">
        <p>⚠️ You have blocked Camera & Microphone access.</p>
        <p id="instructions">To allow access, go to your browser settings:</p>
        <ul id="browserInstructions"></ul>
        <button onclick="reloadPage()" class="btn btn-success">I Have Allowed</button>
    </div>
</body>
 <script>
     let updatedUrl = window.location.origin + window.location.pathname;
    
     history.replaceState(null, '', updatedUrl);
     $('#connect-btn').attr('disabled','disabled');
  let peer; // PeerJS object
  let localStream;
  let screenStream;
  let peers = {}; // To store connected peers
  let dataChannels = {}; // To store data channels for messaging
  const videoGrid = document.getElementById("videos");
  const localVideo = document.getElementById("local-video");
  const initializeSection = document.getElementById("initialize-section");
  const joinSection = document.getElementById("join-section");
  const initializeBtn = document.getElementById("initialize-btn");
  const connectBtn = document.getElementById("connect-btn");
  const muteBtn = document.getElementById("mute-btn");
  const videoBtn = document.getElementById("video-btn");
  const peerIdInput = document.getElementById("peer-id");
  const remoteIdInput = document.getElementById("remote-id");
  const sendMessageButton = document.getElementById("sendMessage");
  const messageInput = document.getElementById("messageBox");
  const chatBox = document.getElementById("chatBox");
  var cam_st='';var a_type='audio-all-on';
  var tid='0';
  var mess_count=0;
  // Initialize Peer with custom Peer ID
  initializeBtn.addEventListener("click", () => {
    var customPeerId = peerIdInput.value.trim()??0;
    customPeerId='dfdfdsd';
    if (!customPeerId) {
      toastr.warning("Please enter a custom Peer ID"+customPeerId);
      return;
    }

    peer = new Peer();

    peer.on("open", id => {
      console.log("Your custom Peer ID is:", id);
      document.getElementById("myname").textContent = `Video Meeting - ${id}`;
      initializeSection.classList.add("hidden");
      joinSection.classList.remove("hidden");
      //connectBtn.disabled = false;
      muteBtn.disabled = false;
      videoBtn.disabled = false;
    });

    peer.on("call", call => {
      call.answer(localStream);
      call.on("stream", userVideoStream => {
        left_addVideoStream(userVideoStream, `video-${call.peer}`);
      });

      call.on("close", () => {
        console.log(`Call with ${call.peer} has ended.`);
        removeVideoStream(`video-${call.peer}`);
        delete peers[call.peer];
      });

      peers[call.peer] = call;
    });

    peer.on("connection", conn => {
      conn.on("data", data => {
        if (data.username && data.device) 
        {
          console.log("Received Metadata hujurst:", data); // Display metadata
        } 
        
      });

      dataChannels[conn.peer] = conn;
    });

    navigator.mediaDevices.getUserMedia(
        {
  video: {
    width: { ideal: 240 },         // Set the ideal width of the video
    height: { ideal: 240 },        // Set the ideal height of the video
    frameRate: { ideal: 10, max: 30 }  // Set frame rate to 30fps
  },
  audio: {
    echoCancellation: true,        // Enable echo cancellation
    noiseSuppression: true,        // Enable noise suppression
    autoGainControl: true          // Enable automatic gain control
  }
}
        )
      .then(stream => {
        localStream = stream;
        localVideo.srcObject = stream;
      })
      .catch(error => {
        console.error("Error accessing camera/microphone:", error);
        toastr.warning("Please allow camera and microphone access.");
      });
  });

  // Connect to a remote peer
  connectBtn.addEventListener("click", () => {
    try {
        var remoteId = document.getElementById("remote-id").value.trim();
        if (!remoteId) {
            toastr.warning("Please enter a valid Remote Peer ID");
            return;
        }

        if (peers[remoteId]) {
            toastr.warning("Already connected to this Peer ID!");
            return;
        }
        
        $('#connect-btn').toggleClass('d-none');
        $('.after_join').toggleClass('d-none');
        
        const metadata = {
            username: "{{Session::get('user')->name ?? ('unknown'.rand(100,999))}}",
            device: 'Mobile'
        };
        
        const call = peer.call(remoteId, localStream);
        
        // Handling error for failed call
        call.on('error', (err) => {
            console.error('Call failed:', err);
            toastr.warning('Failed to connect to the peer: ' + err.message);
        });

        call.on("stream", userVideoStream => {
            left_addVideoStream(userVideoStream, `video-${remoteId}`);
        });
        call.on("close", () => {
            console.log(`Call with ${remoteId} has ended.`);
            removeVideoStream(`video-${remoteId}`);
            delete peers[remoteId];
        });

        peers[remoteId] = call;

        const conn = peer.connect(remoteId); // Create a data connection
        conn.on('error', (err) => {
            console.error('Data connection failed:', err);
            toastr.warning('Failed to establish data connection: ' + err.message);
        });

        conn.on("open", () => {
            console.log(`Data channel open with ${remoteId}`);
            tid=remoteId;
            //class_status();
            conn.send(metadata); 
            dataChannels[remoteId] = conn;
            Object.values(dataChannels).forEach(conn => conn.send({ v_type: cam_st,message:"{{substr(Session::get('user')->name,0,1)}}{{substr(Session::get('user')->name, -1)}}" }));
        });

        conn.on("data", data => {
            if (data.username && data.device) 
           {
              console.log("Received Metadata 11:", data);
              console.log(".user-name-"+conn.peer);// Display metadata
              //$('.user-name-video-'+conn.peer).html(data.username);
            }
            else if(data.v_type)
            {
                // toastr.warning(data.v_type)
                
                
                // $('.user-name-video-'+conn.peer).toggleClass('d-none');
                if(data.v_type=='video-off')
                {
                    var profileIconDiv = $('<div>', {
                        class: 'profile-icon  prfl_'+conn.peer,
                        text: data.message
                    });
                    $('#video-'+conn.peer).parent().append(profileIconDiv);
                    $('#video-'+conn.peer).addClass('d-none');
                    $('#video-'+conn.peer).parent().addClass('p_col h_20vh mb-4');
                    
                }
                if(data.v_type=='video-on')
                {
                    $('.prfl_'+conn.peer).remove();
                    $('#video-'+conn.peer).removeClass('d-none');
                    $('#video-'+conn.peer).parent().removeClass('p_col h_20vh mb-4');
                }
                
                
            }
            else if(data.a_type)
            {
                a_type=data.a_type;
                //alert(data.message);
                if(data.a_type=='audio-all-on')
                {
                    localStream.getAudioTracks()[0].enabled = true;
                    var mic_st=localStream.getAudioTracks()[0].enabled ? "Mute" : "Unmute";
                    $('.mic').removeClass('fa-microphone-slash');
                    $('.mic').addClass('fa-microphone');
                    $('.mic').removeClass('c-none');
                    toastr.info('Admin Enable Your Mic');
                }
                else
                {
                    localStream.getAudioTracks()[0].enabled = false;
                    var mic_st=localStream.getAudioTracks()[0].enabled ? "Mute" : "Unmute";
                    $('.mic').addClass('fa-microphone-slash');
                    $('.mic').removeClass('fa-microphone');
                    $('.mic').addClass('c-none');
                    toastr.info('Admin Block Your Mic');
                }
               
            }
            else if(data.hand_type)
            {
                toastr.warning(data.message);
                hand_show_ani();
            }
            else if(data=='callout')
            {
                toastr.warning('Meeting is ended By Admin');
                setTimeout(function() {
                   location.assign("{{$setting[9]->value}}/home/student_live_class_list");
                }, 5000);
               
            }
            else 
            {
                if(!data.v_type)
                {
                    displayMessage("Admin ", data); // Display chat message
                    console.log("ddd :", data);
                }
             
            }
        });
    } catch (error) {
        toastr.warning("An error occurred while connecting: " + error.message);
        console.error("Error:", error);
    }
});


  // Messaging
  sendMessageButton.addEventListener("click", () => {
    const message = messageInput.value.trim();
    if (message) 
    {
      displayMessage("You ", message);
      const chatdata = {
            std_name: "{{Session::get('user')->name ?? ('unknown'.rand(100,999))}}",
            message: message
        };
      Object.values(dataChannels).forEach(conn => conn.send(chatdata));
      messageInput.value = ""; // Clear input
    }
  });

  function displayMessage(sender, message) {
      if(sender !='You ')
      {
          mess_count++;
          $('.mess_count').html(mess_count);
          if(mess_count >0)
            {
                 $('.mess_count').removeClass('d-none');
            }
            else
            {
                $('.mess_count').addClass('d-none');
            }
      }
    const messageElement = document.createElement("p");
    messageElement.textContent = `${sender}: ${message}`;
    chatBox.appendChild(messageElement);
    chatBox.scrollTop = chatBox.scrollHeight;
  }

  // Add video stream
  function addVideoStream(stream, streamId) {
    if (document.getElementById(streamId)) return;
    const colDiv = document.createElement("div");
    colDiv.classList.add("col-4", "mb-4");
    const sideContentDiv = document.createElement("div");
    sideContentDiv.classList.add("side-content");
    const span = document.createElement("span");
    span.textContent = streamId;
    sideContentDiv.appendChild(span);
    
    
    const video = document.createElement("video");
    video.srcObject = stream;
    video.autoplay = true;
    video.id = streamId;
    sideContentDiv.appendChild(video);
    colDiv.appendChild(sideContentDiv);
    videoGrid.appendChild(colDiv);
  }
  function left_addVideoStream(stream, streamId) {
    if (document.getElementById(streamId))
    
    {
        //toastr.warning(streamId)
         return;
    }   
    
    
    const video = document.createElement("video");
    video.srcObject = stream;
    video.autoplay = true;
    video.id = streamId;
    
    document.getElementById("videos_left").appendChild(video);
  }

  // Remove video stream
  function removeVideoStream(streamId) {
    const video = document.getElementById(streamId);
    if (video) {
      videoGrid.removeChild(video);
    }
  }

  // Mute/Unmute
  muteBtn.addEventListener("click", () => {
      if(a_type=='audio-all-off')
      {
          toastr.info('Admin Block your mic ');
          return
      }
    localStream.getAudioTracks()[0].enabled = !localStream.getAudioTracks()[0].enabled;
    //muteBtn.textContent = localStream.getAudioTracks()[0].enabled ? "Mute" : "Unmute";
    var mic_st=localStream.getAudioTracks()[0].enabled ? "Mute" : "Unmute";
    $('.mic').toggleClass('fa-microphone-slash');
    $('.mic').toggleClass('fa-microphone');
  });

  // Video On/Off
  videoBtn.addEventListener("click", () => {
    localStream.getVideoTracks()[0].enabled = !localStream.getVideoTracks()[0].enabled;
    //videoBtn.textContent = localStream.getVideoTracks()[0].enabled ? "Turn Video Off" : "Turn Video On";
    cam_st=localStream.getVideoTracks()[0].enabled ? "video-on" : "video-off";
    $('#local-video').parent().parent().toggleClass('p_col');
    $('.profile-my').toggleClass('d-none');
    $('#local-video').toggleClass('d-none');
    $('.lsp1').toggleClass('d-none');
    
    $('.cam').toggleClass('fa-video-camera');
    $('.cam').toggleClass('fa-video-slash');
    Object.values(dataChannels).forEach(conn => conn.send({ v_type: cam_st,message:"{{substr(Session::get('user')->name,0,1)}}{{substr(Session::get('user')->name, -1)}}" }));
  });

    document.getElementById("shareScreen").addEventListener("click", () => {
        if (navigator.userAgent.includes("Mobi")) {
            toastr.warning("Screen sharing is not supported on mobile devices. Please use a desktop browser1.");
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getDisplayMedia) {
            toastr.warning("Screen sharing is not supported on your device or browser. Please use a desktop browser.");
            return;
        }

        navigator.mediaDevices.getDisplayMedia({
            video: true,
            audio: false
        }).then((stream) => {
            screenStream = stream;
            const videoTrack = screenStream.getVideoTracks()[0];
            videoTrack.onended = () => {
                // Switch back to camera when screen sharing stops
                const sender = peer.connections[Object.keys(peer.connections)[0]][0].peerConnection
                    .getSenders().find(s => s.track.kind === "video");
                sender.replaceTrack(localStream.getVideoTracks()[0]);
            };

            // Replace the video track with screen track
            const sender = peer.connections[Object.keys(peer.connections)[0]][0].peerConnection
                .getSenders().find(s => s.track.kind === "video");
            sender.replaceTrack(videoTrack);
        });
    });
  document.getElementById("call-cut").addEventListener("click", () => {
    //location.assign("{{url('/')}}/callout");
    $('.ph1').addClass('fa fa-spinner fa-spin');
    $('.ph1').addClass('fa fa-phone');
    $('')
    Object.values(dataChannels).forEach(conn => conn.send('callout'));
    setTimeout(function() {
            location.assign("{{$setting[9]->value}}/home/student_live_class_list");
        }, 5000);
  });
  $('#initialize-btn').addClass('d-none');
function toggleChat() 
{
    var chatbox = document.getElementById("chatbox");
    chatbox.style.display = (chatbox.style.display === "flex") ? "none" : "flex";
    mess_count=0;
    $('.mess_count').html(mess_count);
    if(mess_count >0)
    {
         $('.mess_count').removeClass('d-none');
    }
    else
    {
        $('.mess_count').addClass('d-none');
    }
}
$('.handUpIcon').click(function() {
    
    Object.values(dataChannels).forEach(conn => conn.send({ hand_type: 'up',message:"{{Session::get('user')->name}} : Hand Up" }));
    hand_show_ani();
    
});
function hand_show_ani()
{
    $('.handUpIcon').addClass('hand-up-animation');
    $('.handUpIcon').addClass('text-warning');
    setTimeout(() => {
        $('.handUpIcon').removeClass('hand-up-animation');
        $('.handUpIcon').removeClass('text-warning');
    }, 1000);
}
</script>
<script>
    function copyFunction() {
      // Get the text field
      var copyText = document.getElementById("remote-id");
        if(!copyText.value)
        {
            return
        }
      // Select the text field
      copyText.select();
      copyText.setSelectionRange(0, 99999); // For mobile devices
    
       var link="{{url('/')}}/join/" + copyText.value;
      navigator.clipboard.writeText(link);
    
      // Alert the copied text
      toastr.warning("Join via link " + link);
    }
    
 $(document).ready(function() {
      checkPermissions();
   
    $('.right-area').on('click', '.side-content', function() {
        setTimeout(() => {
        var h_name = $(this).find('span').html();
        var videoElement = $(this).find('video')[0];
        var vid= videoElement.id??0
           
        $('.pr1').html(h_name + " is presenting");
        },2000);
    });
    
});

 function checkPermissions() {
    Promise.all([
        navigator.permissions.query({ name: "camera" }),
        navigator.permissions.query({ name: "microphone" })
    ]).then(([cameraStatus, micStatus]) => {
        console.log("Camera Permission:", cameraStatus.state);
        console.log("Mic Permission:", micStatus.state);

        if (cameraStatus.state === "granted" && micStatus.state === "granted") {
            console.log("✅ Camera & Microphone Access Already Granted");
        } else if (cameraStatus.state === "denied" || micStatus.state === "denied") {
            showPopup(); // अगर परमिशन ब्लॉक हो गई है तो पॉपअप दिखाएँ
        } else {
            requestPermission(); // अगर परमिशन अभी तक नहीं दी गई तो अनुरोध करें
        }
    });
}

function requestPermission() {
    navigator.mediaDevices.getUserMedia(
        {
  video: {
    width: { ideal: 240 },         // Set the ideal width of the video
    height: { ideal: 240 },        // Set the ideal height of the video
    frameRate: { ideal: 10, max: 30 }  // Set frame rate to 30fps
  },
  audio: {
    echoCancellation: true,        // Enable echo cancellation
    noiseSuppression: true,        // Enable noise suppression
    autoGainControl: true          // Enable automatic gain control
  }
}
        )
        .then((stream) => {
            console.log("✅ Camera & Microphone Access Granted");
            hidePopup();
        })
        .catch((error) => {
            console.log("❌ Permission Denied:", error);
            showPopup();
        });
}

function showPopup() {
    document.getElementById("overlay").style.display = "block";
    document.getElementById("permissionPopup").style.display = "block";

    // Instructions for different browsers
    let browserInstructions = document.getElementById("browserInstructions");
    let instructions = "";

    if (navigator.userAgent.includes("Chrome")) {
        instructions = `<li>Click on 🔒 (Lock Icon) in the address bar.</li>
                        <li>Find "Camera" and "Microphone".</li>
                        <li>Change "Block" to "Allow" or Rest Permissions .</li>
                        
                        <li>Reload the page.</li>`;
    } else if (navigator.userAgent.includes("Firefox")) {
        instructions = `<li>Click on the permissions icon (🔒) in the address bar.</li>
                        <li>Find "Permissions".</li>
                        <li>Click on "X" to reset permissions.</li>
                        <li>Reload the page.</li>`;
    } else if (navigator.userAgent.includes("Safari")) {
        instructions = `<li>Go to Safari > Preferences > Websites.</li>
                        <li>Find "Camera" and "Microphone".</li>
                        <li>Set them to "Allow".</li>
                        <li>Reload the page.</li>`;
    } else {
        instructions = `<li>Go to your browser settings.</li>
                        <li>Find "Camera" and "Microphone" settings.</li>
                        <li>Allow access.</li>
                        <li>Reload the page.</li>`;
    }

    browserInstructions.innerHTML = instructions;
}

function hidePopup() {
    document.getElementById("overlay").style.display = "none";
    document.getElementById("permissionPopup").style.display = "none";
}

function reloadPage() {
    location.reload();
}
var peer1= new Peer();
function class_status()
{
     var remoteId = document.getElementById("remote-id").value.trim();
    // toastr.warning(remoteId);
    var conn12;
    
    if(tid==0 || tid=='0')
    {
        $('#t_remote').html('Class not started by host');
        $('#connect-btn').html('Please wait');
        $('#connect-btn').attr('disabled','disabled');
         $('#connect-btn').attr('title','Class not started by host');
        conn12 = peer1.connect(remoteId); // Create a data connection
        conn12.on('error', (err) => {
            console.error('Data connection failed:', err);
            toastr.warning('Failed to establish data connection: ' + err.message);
        });
        
        conn12.on("open", () => {
            console.log(`Data channel open with1 ${remoteId}`);
            tid=remoteId;
            //alert(tid);
        });
        console.log(conn12);
       // alert(tid);
    }
    else
    {
        $('#t_remote').html('Class started');
        $('#connect-btn').html('Join Now');
        $('#connect-btn').removeAttr('disabled');
        clearInterval(intervalId);
         toastr.warning('Class started');
        //conn12.close();
    }
}
</script>
@if(Request::segment(2)!=0)
    <script>
         var intervalId='';
     $(document).ready(function() {
        $("#remote-id").val("{{Request::segment(2)}}");
        $('#initialize-btn').click();
        $('.after_join').toggleClass('d-none');
        $('#connect-btn').addClass('d-none');
        $('#remote-id').addClass('d-none');
       $('#connect-btn').attr('disabled','disabled');
        setTimeout(function() {
            $('#connect-btn').removeClass('d-none');
            
            if(tid==0 || tid=='0')
            {
                $('#t_remote').html('Class not started by host');
                 intervalId = setInterval(() => {
                     class_status();
                }, 2000);
            }
            

        }, 6000);
        
        
    });
        
        
    </script>
@endif
</html>
