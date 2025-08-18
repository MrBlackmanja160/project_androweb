var handleFirebase = function(base_url) {
    //Firebase
MsgElem = document.getElementById("msg");
TokenElem = document.getElementById("token");
NotisElem = document.getElementById("notis");
ErrElem = document.getElementById("err");
var firebaseConfig = {
    apiKey: "AIzaSyDIWKm50CYdydaqaI1FHyQmUarV_myorNM",
    authDomain: "mataramretail.firebaseapp.com",
    databaseURL: "https://mataramretail.firebaseio.com",
    projectId: "mataramretail",
    storageBucket: "mataramretail.appspot.com",
    messagingSenderId: "914332791329",
    appId: "1:914332791329:web:0fbbe0fea56b5642312960",
    measurementId: "G-NDKPE69NGW"
};
// Initialize Firebase
firebase.initializeApp(firebaseConfig);
firebase.analytics();


const messaging = firebase.messaging();
messaging
    .requestPermission()
    .then(function () {
        MsgElem.innerHTML = "Notification permission granted." 
        console.log("Notification permission granted.");
        
        // get the token in the form of promise
        return messaging.getToken()
    })
    .then(function(token) {
        updateToken(token);
        TokenElem.innerHTML = "token is : " + token
        console.log(token);
    })
    .catch(function (err) {
        ErrElem.innerHTML =  ErrElem.innerHTML + "; " + err
     //   console.log("Unable to get permission to notify.", err);
    });

messaging.onMessage(function(payload) {
    console.log("Message received. ", payload);
    NotisElem.innerHTML = NotisElem.innerHTML + JSON.stringify(payload);
    //kenng - foreground notifications
    const {title, ...options} = payload.notification;
    navigator.serviceWorker.ready.then(registration => {
        registration.showNotification(title, options);
    });
    //playing sound
    var audio = new Audio(base_url+'assets/sound/notifikasi.mp3');
    var playaudio = audio.play();

    if (playaudio !== undefined) {
        playaudio.then(_ => {
          // Automatic playback started!
          // Show playing UI.
        })
        .catch(error => {
          // Auto-play was prevented
          // Show paused UI.
        });
      }
    

    var hasil = payload.notification;
    var pesan  = hasil.body;
    var judul = hasil.title;
    var profil = base_url+""+payload.data.profil;
    cekNotifikasi();

    //MERRELAKANMU
    $.gritter.add({
        title: judul,
        text: pesan,
        image: profil,
		sticky: true,
	    time: '',
		class_name: 'my-sticky-class',
        before_open: function(){
        //	alert('I am called before it opens');
        },
        after_open: function(e){
        //	alert('I am called after it opens: \nI am passed the jQuery object for the created Gritter element...\n' + e);
        },
        before_close: function(manual_close) {
        //	var manually = (manual_close) ? 'The \'X\' was clicked to close me!' : '';
        //	alert('I am called before it closes: I am passed the jQuery object for the Gritter element... \n' + manually);
        },
        after_close: function(manual_close){
        //	var manually = (manual_close) ? 'The \'X\' was clicked to close me!' : '';
        //	alert('I am called after it closes. ' + manually);
        }
    });
    //MAAFKAN AKU
});
cekNotifikasi();

    function cekNotifikasi(){
        $.ajax({
            type: "POST",
            url: base_url + "Auth/cekNotifikasi",
			success: function(msg) {
                var jmlnotif = msg.Jmlnotif;
                console.log("ini jumlah notif "+jmlnotif);
                if(jmlnotif=="0" || jmlnotif==""){
                     $("#jmlnotifikasi").css("display","none");
                }else{
                    $("#jmlnotifikasi").html(jmlnotif);
                    $("#jmlnotifikasi").css("display","block");

                }
			
			}
		});
    }


$(document).on("click","#detailnotifikasi",function(e){

    $.ajax({
        type: "POST",
        url: base_url + "Auth/isinotifikasi",
        success: function(msg) {
           $("#isinotifikasi").html(msg);
        }
    });


});

$(document).on("click",".notifbaca",function(e){
    var id = $(this).data("id");
    $.ajax({
        type: "POST",
        data : {id:id},
        url: base_url + "Auth/notifbaca",
        success: function(msg) {
/*
            var jmlnotif = msg.Jmlnotif;
            var link     = msg.Link;
            if(jmlnotif=="0"){
                 $("#jmlnotifikasi").css("display","none");
            }else{
                $("#jmlnotifikasi").html(jmlnotif);
                $("#jmlnotifikasi").css("display","block");
            }
            */
            link = msg.Link;
            window.location.href = base_url+""+link;
          
        }
    });

})


function updateToken(token){
    $.ajax({
        type: "POST",
        url: base_url + "Auth/updateToken",
        data: {token:token},
        success: function(msg) {
            var Sukses = msg.Sukses;
            var Pesan = msg.Pesan;
            if(Sukses == "Y"){
                console.log("update Token Successfully");
            }
        }
    });

}

//-- end of firebase
}

var FirebaseGo = function () {
	"use strict";
	return {
		//main function
		init: function (base_url) {
			handleFirebase(base_url);
		}
	};
}();