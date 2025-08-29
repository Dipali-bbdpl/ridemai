importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');

firebase.initializeApp({
    apiKey: "AIzaSyBNfDDSWLMTtVpDy58bnhhU4x_1jLoJnJA",
    authDomain: "yayik-f5c55.firebaseapp.com",
    projectId: "yayik-f5c55",
    storageBucket: "",
    messagingSenderId: "617710970918",
    appId: "",
    measurementId: ""
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function (payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body ? payload.data.body : '',
        icon: payload.data.icon ? payload.data.icon : ''
    });
});