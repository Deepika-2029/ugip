// committee.js

// Page load hone ke baad hi AOS start hoga
window.addEventListener("load", function () {

  // check karo AOS load hua ya nahi
  if (typeof AOS !== "undefined") {

    AOS.init({
      duration: 900,
      once: true,
      offset: 80,
      easing: "ease-in-out"
    });

  } else {
    console.error("AOS library load nahi hui");
  }

});
