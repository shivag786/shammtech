@php
    $setting = DB::table('settings')->get();
  
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Video Meet Create</title>
  <link rel="icon" href="{{$setting[8]->value}}/{{$setting[6]->value}}" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet" />
  <link rel="stylesheet" href="{{url('/')}}/assets/css/style.css?v1.144" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!--<script src="https://unpkg.com/peerjs@1.5.4/dist/peerjs.min.js"></script>-->
  <script src="https://unpkg.com/peerjs@1.4.7/dist/peerjs.min.js"></script>
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
  <style>
  .v-none
  {
      visibility: hidden !important;
  }
  video
  {
      border-radius: 10px;
  }
  .h_20vh
  {
      height: 30vh !important;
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
            height: 65vh;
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
            right: 11.7rem;
            bottom: 6.7rem;
            color: #ffffff;
            font-weight: 600;
        }
        @media only screen and (max-width: 600px) {
          .p_col {
            height: 40vh;
          }
          .mess_count
            {
                position: absolute;
                font-size: 30px;
                right: 8.6rem;
                bottom: 4rem;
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
        .st_video_scrl
        {
            overflow: hidden;
            height: 60vh;
            overflow-y: scroll;
            scroll-behavior: smooth;
        }
  </style>
</head>

<body>
  <div class="container pt-4">

    <h6 style="text-align: center;" class="text-white" id="myname">Custom Peer ID Video Meeting</h1>
    <div class="container presenting-container">
      <div class="presenting">
        <span class="smallImg bg-white" style="    padding: 2px 10px;    font-weight: 700;">R</span>
        <h3 class="blink-soft pr1">Admin is presenting</h3>
      </div>
    </div>
    <!-- content -->
    <div class="container content-container">
      <div class="row">
        <div class="col-lg-6 col-12  left-area" id="videos_left">
          <div class="profile-icon profile-admin d-none">A</div>
          <video id="local-video" autoplay muted></video>
          <span class="lsp1 d-none">Online Class</span>
        </div>
        <div class="col-lg-6 col-12 right-area">
          <div class="row mb-4" id="videos">
            
          </div>
          
        </div>
      </div>
    </div>
    <!-- footer -->
    <div class="container mt-5">
      <div class="footer-content d-flex justify-content-between">
        <h2 class="v-none">Class Meeting</h2>
        <div class="middle-icons" id="controls">
            <div id="initialize-section">
              <input type="text" id="peer-id" placeholder="Enter your Name" class="d-none" value="{{$mid??'0'}}">
              <button class="btn btn-primary" id="initialize-btn">Create</button>
            </div>
            <div id="join-section" class="hidden1">
              <input type="text" id="remote-id" placeholder="Enter Remote Peer ID" class="d-none">
              <span id="connect-btn" class="bg-success d-none">
                <i class="fa fa-phone" aria-hidden="true"></i>
              </span>
              <span id="mute-btn" title="Microphone On/Off">
                <i class="fa fa-microphone mic" aria-hidden="true"></i>
              </span>
              <span id="video-btn" title="Video On/off">
                <i class="fa fa-video-camera cam"  aria-hidden="true"></i>
              </span>
              <span class="d-none">
                <i class="fa fa-cc" aria-hidden="true"></i>
              </span>
              <span>
                <i class="fa fa-hand-paper-o handUpIcon" aria-hidden="true"></i>
              </span>
              <span id="shareScreen" title="Share Screen">
                <i class="fa fa-caret-square-o-up" aria-hidden="true"></i>
              </span>
              <span id="user-mute-btn" title="User Microphone On/Off">
                <i class="fa fa-user user_mic" aria-hidden="true"></i>
              </span>
              <span class="d-none">
                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
              </span>
              <span id="call-cut" title="End Meeting" class="bg-danger">
                <i class="fa fa-phone ph1" aria-hidden="true"></i>
              </span>
              <span id="ddddd" title="End Meeting" class="d-none">
                <i class="fa fa-phone" aria-hidden="true"></i>
              </span>
            </div>
        </div>
        <div class="end-icons">
          <span>
            <i class="fa fa-info-circle" aria-hidden="true"></i>
          </span>
          <span>
            <i class="fa fa-users" aria-hidden="true"></i>
          </span>
          <span  onclick="toggleChat()">
              <span class="mess_count d-none">0</span>
            <i class="fa fa-commenting-o" aria-hidden="true"></i>
          </span>
          <span onclick="copyFunction()" title="Copy Link and share">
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
  var cam_st='video-on-start';var a_type='audio-all-on';
  var mess_count=0;
  // Initialize Peer with custom Peer ID
  
  initializeBtn.addEventListener("click", () => {
    var customPeerId = (peerIdInput.value.trim())??'{{rand(10000,999999)}}';
    // customPeerId='{{rand(10000,999999)}}';
    if (!customPeerId) {
      toastr.warning("Please enter a custom Peer ID");
      return;
    }

    peer = new Peer(customPeerId);

    peer.on("open", id => {
        document.getElementById("peer-id").value=id;
      console.log("Your custom Peer ID is:", id);
      document.getElementById("myname").textContent = `Video Meeting - ${id}`;
      initializeSection.classList.add("hidden");
      joinSection.classList.remove("hidden");
      connectBtn.disabled = false;
      muteBtn.disabled = false;
      videoBtn.disabled = false;
    });

    peer.on("call", call => {
      call.answer(localStream);
      
      call.on("stream", userVideoStream => {
        addVideoStream(userVideoStream, `video-${call.peer}`);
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
          console.log("Received Metadata 11:", data);
          console.log(".user-name-"+conn.peer);// Display metadata
          $('.user-name-video-'+conn.peer).html(data.username);
            
        var st_video = $('#videos .col-4').length;
        if(st_video > 6)
        {
            $('#videos').addClass('st_video_scrl');
        }
        else
        {
            $('#videos').removeClass('st_video_scrl');
        }

          Object.values(dataChannels).forEach(conn => conn.send({ v_type: cam_st,message:"A" }));
          Object.values(dataChannels).forEach(conn => conn.send({ a_type: a_type,message:a_type }));
        }
        else if(data.v_type=='video-off' || data.v_type=='video-on')
        {
            //toastr.warning(data.v_type)
            $('#video-'+conn.peer).toggleClass('d-none');
            $('#video-'+conn.peer).parent().toggleClass('p_col h_20vh');
            $('.user-name-video-'+conn.peer).toggleClass('d-none');
            if(data.v_type=='video-off')
            {
                var profileIconDiv = $('<div>', {
                    class: 'profile-icon  prfl_'+conn.peer,
                    text: data.message
                });
                $('#video-'+conn.peer).parent().append(profileIconDiv);
                
            }
            else
            {
                $('.prfl_'+conn.peer).remove();
            }
            
        }
        else if(data.hand_type)
        {
            toastr.info(data.message);
            hand_show_ani();
        }
        else if(data=='callout')
        {
            $('#video-'+conn.peer).parent().parent().remove();
        }
        else 
        {
            if(data.std_name)
            {
                displayMessage(conn.peer, data); // Display chat message
            }
          
        }
      });

      dataChannels[conn.peer] = conn;
    });

    navigator.mediaDevices.getUserMedia({
  video: {
    width: { ideal: 640 },         // Set the ideal width of the video
    height: { ideal: 360 },        // Set the ideal height of the video
    frameRate: { ideal: 30, max: 30 }  // Set frame rate to 30fps
  },
  audio: {
    echoCancellation: true,        // Enable echo cancellation
    noiseSuppression: true,        // Enable noise suppression
    autoGainControl: true          // Enable automatic gain control
  }
})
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
    const remoteId = remoteIdInput.value.trim();
    if (!remoteId) {
      toastr.warning("Please enter a valid Remote Peer ID");
      return;
    }

    if (peers[remoteId]) {
      toastr.warning("Already connected to this Peer ID!");
      return;
    }
 const metadata = {
    username: 'Teacher',
    device: 'Mobile'
  };

   
    const call = peer.call(remoteId, localStream);
    call.on("stream", userVideoStream => {
      addVideoStream(userVideoStream, `video-${remoteId}`);
    //   console.log('Metadata received:', call.metadata);
    });
    call.on("close", () => {
      console.log(`Call with ${remoteId} has ended.`);
      removeVideoStream(`video-${remoteId}`);
      delete peers[remoteId];
    });

    peers[remoteId] = call;

    const conn = peer.connect(remoteId); // Create a data connection
    conn.on("open", () => {
      console.log(`Data channel open with ${remoteId}`);
      conn.send(metadata);
      dataChannels[remoteId] = conn;
    });

    conn.on("data", data => {
      displayMessage(remoteId, data);
      console.log("Received Metadata tttttpage:", data); 
    });
  });

  // Messaging
  sendMessageButton.addEventListener("click", () => {
    const message = messageInput.value.trim();
    if (message) {
      displayMessage("You", message);
      Object.values(dataChannels).forEach(conn => conn.send(message));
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
    messageElement.textContent = `${message.std_name??'You'}: ${message.message??message}`;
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
    span.classList.add("user-name-"+streamId);
    span.textContent = 'unknown';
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
        toastr.warning(streamId)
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
    $('#videos_left').toggleClass('p_col');
    $('.profile-admin').toggleClass('d-none');
    $('#local-video').toggleClass('d-none');
    $('.lsp1').toggleClass('d-none');
    $('.cam').toggleClass('fa-video-camera');
    $('.cam').toggleClass('fa-video-slash');
    Object.values(dataChannels).forEach(conn => conn.send({ v_type: cam_st,message:"A" }));
  });

    document.getElementById("shareScreen").addEventListener("click", () => {
    if (navigator.userAgent.includes("Mobi")) {
        toastr.warning("Screen sharing is not supported on mobile devices. Please use a desktop browser.");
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
        const screenVideoTrack = screenStream.getVideoTracks()[0];

        // Replace the camera video track with the screen share video track
        Object.keys(peer.connections).forEach(peerId => {
            const peerConn = peer.connections[peerId][0].peerConnection;
            
            // Ensure the sender exists before calling replaceTrack
            const sender = peerConn.getSenders().find(s => s.track && s.track.kind === "video");

            if (sender) {
                console.log(`Replacing video track for peer: ${peerId}`);
                sender.replaceTrack(screenVideoTrack).catch(err => {
                    console.error("Error replacing video track:", err);
                });
            } else {
                console.warn(`Sender not found for peer: ${peerId}`);
                // If sender is not found, we need to ensure video track is added to the peer connection
                addVideoTrackToPeer(peerConn, screenVideoTrack);
            }
        });

        // Handle when the user stops screen sharing
        screenVideoTrack.onended = () => {
            console.log("Screen sharing stopped, reverting to camera.");

            // Replace the screen share track back with the camera video track
            Object.keys(peer.connections).forEach(peerId => {
                const peerConn = peer.connections[peerId][0].peerConnection;

                // Ensure the sender exists before calling replaceTrack
                const sender = peerConn.getSenders().find(s => s.track && s.track.kind === "video");

                if (sender) {
                    console.log(`Reverting video track for peer: ${peerId}`);
                    sender.replaceTrack(localStream.getVideoTracks()[0]).catch(err => {
                        console.error("Error reverting video track:", err);
                    });
                } else {
                    console.warn(`Sender not found for peer: ${peerId}`);
                    // Add the camera video track if sender is not found
                    addVideoTrackToPeer(peerConn, localStream.getVideoTracks()[0]);
                }
            });
        };
    }).catch((error) => {
        toastr.warning("Error accessing screen share:", error);
    });
});

// Helper function to ensure the video track is added to the peer connection
function addVideoTrackToPeer(peerConn, videoTrack) {
    const stream = new MediaStream([videoTrack]);
    peerConn.addTrack(videoTrack, stream);
    console.log("Video track added to peer connection.");
}

    $("#user-mute-btn").click(function(){
        if(a_type=='audio-all-off')
        {
            a_type='audio-all-on';
        }
        else
        {
            a_type='audio-all-off';
        }
        $('.user_mic').toggleClass('fa-user-slash');
        Object.values(dataChannels).forEach(conn => conn.send({ a_type: a_type,message:a_type }));
    });
  document.getElementById("call-cut").addEventListener("click", () => {
    $('.ph1').addClass('fa fa-spinner fa-spin');
    $('.ph1').addClass('fa fa-phone');
    Object.values(dataChannels).forEach(conn => conn.send('callout'));
    setTimeout(function() {
          location.assign("{{url('/')}}/meeting-list");
        }, 5000);
  });
</script>
<script>
    function copyFunction() {
      // Get the text field
      var copyText = document.getElementById("peer-id");
        //toastr.warning(copyText.value)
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
           //toastr.warning(h_name)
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
    navigator.mediaDevices.getUserMedia({
  video: {
    width: { ideal: 640 },         // Set the ideal width of the video
    height: { ideal: 360 },        // Set the ideal height of the video
    frameRate: { ideal: 30, max: 30 }  // Set frame rate to 30fps
  },
  audio: {
    echoCancellation: true,        // Enable echo cancellation
    noiseSuppression: true,        // Enable noise suppression
    autoGainControl: true          // Enable automatic gain control
  }
})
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

$('#initialize-btn').addClass('d-none');
function toggleChat() 
{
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
    var chatbox = document.getElementById("chatbox");
    chatbox.style.display = (chatbox.style.display === "flex") ? "none" : "flex";
}
$('.handUpIcon').click(function() {
    
    Object.values(dataChannels).forEach(conn => conn.send({ hand_type: 'up',message:"Admin  : Hand Up" }));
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
@if(Request::segment(2)!=0)
    <script>
     $(document).ready(function() {
        //   toastr.info("Copies Link , Share and Join");
        $('#initialize-btn').addClass('d-none');
        $('#connect-btn').addClass('d-none');
        $('#remote-id').addClass('d-none');
        setTimeout(function() {
            $('#initialize-btn').click();
            //$('.handUpIcon').click();
            //$('#call-cut').click();
        }, 1000);
        setTimeout(function() {
            toastr.warning("Meeting Time is over.");
            $('#call-cut').click();
        }, {{$mins}});
    });
        
        
    </script>
@endif
</html>
