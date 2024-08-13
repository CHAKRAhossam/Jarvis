// function showPopUp(actionId){
//     document.getElementById('comment_'+ actionId).style.display ='block'
// }



 function showPopUp(actionId) {
    let commentCard = document.getElementById('comment_' + actionId);
    commentCard.style.display = 'block';

    // Add event listener to close the card when clicking outside
    document.addEventListener('click', function(event) {
        // Check if the click is outside the comment card
        if (!commentCard.contains(event.target) && event.target.id !== 'reject') {
            commentCard.style.display = 'none';
            console.log("dispear");
            
        }
    }, { once: true }); // The { once: true } option ensures the event listener is removed after being triggered
}
    