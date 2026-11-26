const config = {
    mode: 'live',
    codec: 'vp8',
    role:'audience',
}

const options = {
    // appId: '7aed4c69656b47c4a98c2f7d19e18678',
    appId: 'aef682e30391494c80bce26b024c8e9f',
    //  appId: '601d656bf62f464296e3167a6aeacc1d',//test
    channel: 'codepie',
    token: null,

}

const rtc = {
    client: null,
    remoteAudioTrack:null,
    remoteVideoTrack:null,
}

const btnPhone = $('#btnPhone');
const remote = $('#remote');
const btnMic = $('#btnMic');


const join = async() => {
    rtc.client = AgoraRTC.createClient(config);
    await rtc.client.join(options.appId, options.channel, options.token || null);
}

async function startOneToOneVideoCall() {
    join().then(() => {
        
        $('#remote').css('border', '1px solid rgba(255,255,255, 0.9)');
        $('#remote').append('<div class="w-100 h-100 d-flex flex-column justify-content-center text-center text-white"><h5 class="offline">Currently Offline</h5></div>'); 
        $('#remote').addClass('deactiveStream');
        rtc.client.on('user-published', async(user, mediaType) => {
           $('#comments').show();
        // $('#like').show();
        // $('#comment-form').show();
        // $('#viewdiv').show();
        $("#remote").removeClass("deactiveStream");  
        // $(".controlBtn").show();  
        $("#remote").removeAttr("style");  
          $('#remote').empty();
          $('#remote').css('boder','0px');
          $('#remote').append('<a class="live" href="javascript:void(0);"><i class="fas fa-circle"></i> Live</a>');

          $('#remote').append('<a href="javascript:void(0);" class="icon-full"><i class="fas fa-expand"></i></a>');
            await rtc.client.subscribe(user, mediaType);
           
            if (mediaType === 'video') {
                rtc.remoteVideoTrack = user.videoTrack;
                rtc.remoteVideoTrack.play('remote');
               
            }
            if (mediaType === 'audio') {
                rtc.remoteAudioTrack= user.audioTrack;
                rtc.remoteAudioTrack.play()
               
            }
        });
    });
}
startOneToOneVideoCall();
const startAudio = async () => {
    rtc.remoteAudioTrack.play()
}
const stopAudio = () => {
    rtc.remoteAudioTrack.stop()
}
//Toggle Microphone
btnMic.click(() => toggleMic());

function toggleMic() {
    if (btnMic.hasClass('fa-signal')) {
        btnMic.addClass('fas fa-volume-mute');
        btnMic.removeClass('fa-signal');
        btnMic.removeClass('fa');
        btnMic.css('color', 'red');
        stopAudio();
    } else {
        btnMic.addClass('fa');
        btnMic.addClass('fa-signal');
        btnMic.removeClass('fas fa-volume-mute');
        btnMic.css('color', 'black');
        startAudio();
    }
}