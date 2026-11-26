var BASE_URL = "https://itanoh.com/";
const config = {
    mode: 'live',
    codec: 'vp8',
    role: 'host',
}

const options = {
    // appId: '7aed4c69656b47c4a98c2f7d19e18678',
     // appId: '7aed4c69656b47c4a98c2f7d19e18678',
    appId: 'aef682e30391494c80bce26b024c8e9f',
    channel: 'codepie',
    token: null,

}

const rtc = {
    client: null,
    localVideoTrack: null,
    localAudioTrack: null,
}

const btnCam = $('#btnCam');
const btnMic = $('#btnMic');
const btnPhone = $('#btnPhone');
const remote = $('#remote');
const local = $('#local');

const join = async () => {
    rtc.client = AgoraRTC.createClient(config);
    await rtc.client.join(options.appId, options.channel, options.token || null);
}

async function startOneToOneVideoCall() {
    join().then(() => {
        startVideo();
        startAudio();
        getCameraDevices();
    });
}



const startVideo = async () => {
    rtc.localVideoTrack = await AgoraRTC.createCameraVideoTrack();
    rtc.client.publish(rtc.localVideoTrack);
    rtc.localVideoTrack.play('local');
}

const startAudio = async () => {
    rtc.localAudioTrack = await AgoraRTC.createMicrophoneAudioTrack();
    rtc.client.publish(rtc.localAudioTrack);
}

const stopVideo = () => {
    rtc.localVideoTrack.close();
    rtc.localVideoTrack.stop();
    rtc.client.unpublish(rtc.localVideoTrack);
}

const stopAudio = () => {
    rtc.localAudioTrack.close();
    rtc.localAudioTrack.stop();
    rtc.client.unpublish(rtc.localAudioTrack);
}


//Toggle Camera
btnCam.click(() => toggleCam());

function toggleCam() {
    if (btnCam.hasClass('fa-video-camera')) {
        btnCam.addClass('fa-video-slash');
        btnCam.removeClass('fa-video-camera');
        btnCam.css('color', 'red');
        stopVideo();

    } else {
        btnCam.addClass('fa-video-camera');
        btnCam.removeClass('fa-video-slash');
        btnCam.css('color', 'White');
        startVideo();
    }
}
//Toggle Microphone
btnMic.click(() => toggleMic());

function toggleMic() {
    if (btnMic.hasClass('fa-microphone')) {
        btnMic.addClass('fa-microphone-slash');
        btnMic.removeClass('fa-microphone');
        btnMic.css('color', 'red');
        stopAudio();
    } else {
        btnMic.addClass('fa-microphone');
        btnMic.removeClass('fa-microphone-slash');
        btnMic.css('color', 'white');
        startAudio();
    }
}

//Toggle Join and Leave
btnPhone.click(() => togglePhone());

function togglePhone() {
    if (btnPhone.hasClass('fas fa-phone')) {
        btnPhone.addClass('fa-window-close');
        btnPhone.removeClass('fas fa-phone');
        btnPhone.css('color', 'red');
        startOneToOneVideoCall();
    } else {
        btnPhone.addClass('fas fa-phone');
        btnPhone.removeClass('fa-window-close');
        btnPhone.css('color', 'white');
        rtc.client.leave();
        stopVideo();
        stopAudio();
    }
}

function getCameraDevices() {
    
    $('#micList').html('');
    $('#camList').html('');
    AgoraRTC.getDevices()
        .then(devices => {
            var totalCameraDevices = false;
            const audioDevices = devices.filter(function (device) {
                return device.kind === "audioinput";
            });
            const videoDevices = devices.filter(function (device) {
                return device.kind === "videoinput";
            });

            if(videoDevices!=""&&audioDevices!="")
            {
                $.ajax({
                    url: 'https://itanoh.com/admin/add_agora_live_streaming',
                    method: 'get',
                    data: { id: "id"},
                    success: function(result) {
                        //console.log(result);
                        
                        if(result!="no")
                        {
                            $('#stream_id').val(result);
                             $('#comment-form').show();
                        }
                    }
                });
            }
            

            videoDevices.forEach(function (camera, i) {
                var name = camera.label;
                var optionId = 'camera_' + i;
                var deviceId = camera.deviceId;
                var selectedCameraId = videoDevices[0].deviceId;
                $('#camList').append('<p><a class="dropdown-item pointer" onclick="changeCamera(' + "'" + deviceId + "'" + ')" id="' + deviceId + '">' + name + '</a></p>');
            });
            audioDevices.forEach(function (mic, i) {
                var name = mic.label;
                var optionId = 'mic_' + i;
                var deviceId = mic.deviceId;
                $('#micList').append('<p><a class="dropdown-item pointer" onclick="changeMic(' + "'" + deviceId + "'" + ')" id="' + deviceId + '">' + name + '</a></p>');
            });
        });
  
}


async function changeCamera(cameraId) {
    rtc.localVideoTrack.setDevice(cameraId).then(() => {
        rtc.client.publish(rtc.localVideoTrack);
        rtc.localVideoTrack.play('local');
        console.log("Changing Camera Device Successfully!");

    }).catch(e => {
        console.log("Changing Camera Device Failed!", e);
    });
    hideCamOptions();
}

function changeMic(micId) {
    rtc.localAudioTrack.setDevice(micId).then(() => {
        rtc.client.publish(rtc.localAudioTrack);

        console.log("Changing Mic Device Successfully!");
    }).catch(e => {
        console.log("Changing Mic Device Failed!", e);
    });
    hideMicOptions();
}

function showCam(){
    $('#camList').css('display','flex');
    setTimeout(()=>{
        hideCamOptions();
    },5000)
}

function hideCamOptions(){
    $('#camList').css('display','none');

}

function showMic(){
    $('#micList').css('display','flex');
    setTimeout(()=>{
        hideMicOptions();
    },5000)
}

function hideMicOptions(){
    $('#micList').css('display','none');

}