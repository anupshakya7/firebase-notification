importScripts('https://www.gstatic.com/firebasejs/9.6.10/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.6.10/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyBH1cZN6WePn1LzJ01RwXrKbVOsLdOJ1Cw",
    authDomain: "ward-1-lmc.firebaseapp.com",
    projectId: "ward-1-lmc",
    storageBucket: "ward-1-lmc.firebasestorage.app",
    messagingSenderId: "217117402316",
    appId: "1:217117402316:web:d0c8e08fb832039901ce69",
    measurementId: "G-GYBSETR8T2"
}); 

const messaging = firebase.messaging();

messaging.onBackgroundMessage(function(payload){
    console.log("Background message received: ",payload);
    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
    });
});