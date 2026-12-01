<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Video Meet Createq</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet" />
  <link rel="stylesheet" href="{{url('/')}}/assets/css/style.css?v1.1" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" ></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://unpkg.com/peerjs@1.4.7/dist/peerjs.min.js"></script>
  <style>
  video
  {
      border-radius: 10px;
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
      font-size: 21px;
    }
    .middle-icons span {
    background: #535353;
    display: inline-block;
    width: 41px;
    height: 38px;
    border-radius: 50%;
    text-align: center;
    margin: 1px 6px;
}
.middle-icons span i:hover, .end-icons span i:hover {
    scale: 1.2;
    transition: 1s;
}
  </style>
  
</head>

<body>
  <div class="container pt-4">

    <h6 style="text-align: center;" class="text-white" id="myname">Custom Peer ID Video Meeting</h1>
    <div class="container presenting-container">
      <div class="presenting">
        <span class="smallImg bg-white" style="    padding: 2px 10px;    font-weight: 700;">R</span>
        <h3 class="blink-soft pr1">Online Class is presenting</h3>
      </div>
    </div>
    <!-- content -->
    <div class="container content-container">
      <div class="row">
        <div class="col-lg-6 col-12  left-area" id="videos_left">
          <video id="local-video" autoplay muted></video>
          <span>Online Class</span>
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
        <h2>Class Meeting</h2>
        <div class="middle-icons" id="controls">
            <div id="initialize-section">
              <input type="text" id="peer-id" placeholder="Enter your Name" class="d-none" value="{{$mid??'0'}}">
              <button class="btn btn-primary" id="initialize-btn">Create</button>
            </div>
            <div id="join-section" class="hidden">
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
                <i class="fa fa-hand-paper-o" aria-hidden="true"></i>
              </span>
              <span id="shareScreen" title="Share Screen">
                <i class="fa fa-caret-square-o-up" aria-hidden="true"></i>
              </span>
              <span class="d-none">
                <i class="fa fa-ellipsis-v" aria-hidden="true"></i>
              </span>
              <span id="call-cut" title="End Meeting">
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
          <span >
            <i class="fa fa-commenting-o" aria-hidden="true"></i>
          </span>
          <span onclick="copyFunction()" title="Copy Link and share">
            <svg class="text-white" width="30" height="30" viewBox="6 2 12 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="icon-xl-heavy"><path fill-rule="evenodd" clip-rule="evenodd" d="M7 5C7 3.34315 8.34315 2 10 2H19C20.6569 2 22 3.34315 22 5V14C22 15.6569 20.6569 17 19 17H17V19C17 20.6569 15.6569 22 14 22H5C3.34315 22 2 20.6569 2 19V10C2 8.34315 3.34315 7 5 7H7V5ZM9 7H14C15.6569 7 17 8.34315 17 10V15H19C19.5523 15 20 14.5523 20 14V5C20 4.44772 19.5523 4 19 4H10C9.44772 4 9 4.44772 9 5V7ZM5 9C4.44772 9 4 9.44772 4 10V19C4 19.5523 4.44772 20 5 20H14C14.5523 20 15 19.5523 15 19V10C15 9.44772 14.5523 9 14 9H5Z" fill="currentColor"></path></svg>
          </span>
          </div>
        </div>
        <div class="d-none">
            <h2>Messaging</h2>
            <textarea id="messageBox" placeholder="Type your message here"></textarea>
            <button id="sendMessage">Send Message</button>
            <div id="chatBox"></div>
          </div>
      </div>
    </div>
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

  // Initialize Peer with custom Peer ID
  
  initializeBtn.addEventListener("click", () => {
    var customPeerId = (peerIdInput.value.trim())??'{{rand(10000,999999)}}';
    // customPeerId='{{rand(10000,999999)}}';
    if (!customPeerId) {
      alert("Please enter a custom Peer ID");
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
       if (data.username && data.device) {
          console.log("Received Metadata 11:", data);
          console.log(".user-name-"+conn.peer);// Display metadata
          $('.user-name-video-'+conn.peer).html(data.username)
        } else {
          displayMessage(conn.peer, data); // Display chat message
        }
      });

      dataChannels[conn.peer] = conn;
    });

    navigator.mediaDevices.getUserMedia({ video: true, audio: true })
      .then(stream => {
        localStream = stream;
        localVideo.srcObject = stream;
      })
      .catch(error => {
        console.error("Error accessing camera/microphone:", error);
        alert("Please allow camera and microphone access.");
      });
  });

  // Connect to a remote peer
  connectBtn.addEventListener("click", () => {
    const remoteId = remoteIdInput.value.trim();
    if (!remoteId) {
      alert("Please enter a valid Remote Peer ID");
      return;
    }

    if (peers[remoteId]) {
      alert("Already connected to this Peer ID!");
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
        alert(streamId)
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
    var cam_st=localStream.getAudioTracks()[0].enabled ? "Mute" : "Unmute";
    $('.cam').toggleClass('fa-video-camera');
    $('.cam').toggleClass('fa-video-slash');
  });

    document.getElementById("shareScreen").addEventListener("click", () => {
        if (navigator.userAgent.includes("Mobi")) {
            alert("Screen sharing is not supported on mobile devices. Please use a desktop browser1.");
            return;
        }
        if (!navigator.mediaDevices || !navigator.mediaDevices.getDisplayMedia) {
            alert("Screen sharing is not supported on your device or browser. Please use a desktop browser.");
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
    location.assign("{{url('/')}}/callout");
  });
</script>
<script>
    function copyFunction() {
      // Get the text field
      var copyText = document.getElementById("peer-id");
        //alert(copyText.value)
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
      alert("Join via link " + link);
    }
 $(document).ready(function() {
    // Use event delegation to handle dynamically added .side-content elements
    $('.right-area').on('click', '.side-content', function() {
        setTimeout(() => {
        var h_name = $(this).find('span').html();
        var videoElement = $(this).find('video')[0];
        var vid= videoElement.id??0
           //alert(h_name)
        $('.pr1').html(h_name + " is presenting");
        },2000);
    });
});

$('#initialize-btn').addClass('d-none');
</script>
@if(Request::segment(2)!=0)
    <script>
     $(document).ready(function() {
       
        $('#initialize-btn').addClass('d-none');
        $('#connect-btn').addClass('d-none');
        $('#remote-id').addClass('d-none');
        setTimeout(function() {
            $('#initialize-btn').click();
        }, 1000);
        
    });
        
        
    </script>
@endif
</html>
