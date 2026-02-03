// Import Firebase (version CDN)
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.1.0/firebase-auth.js";

// Configuration Firebase
const firebaseConfig = {
  apiKey: "AIzaSyDHVxJny7owdrpfaQmtvmLbZ4NwGalqmrg",
  authDomain: "fir-laravel-ff1c2.firebaseapp.com",
  projectId: "fir-laravel-ff1c2",
  storageBucket: "fir-laravel-ff1c2.firebasestorage.app",
  messagingSenderId: "485255277783",
  appId: "1:485255277783:web:200f0cd8041fba1f0d9492"
};

// Initialiser Firebase
const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);

console.log("Firebase chargé ✅");
  console.log("Application Firebase :", app.name);


  console.log("%c Firebase est prêt ! 🚀", "color: #ffca28; font-weight: bold; font-size: 16px;");