function showPopUp(actionId) {
    let commentCard = document.getElementById('comment_' + actionId);

    commentCard.style.display = 
    (commentCard.style.display === 'none' || commentCard.style.display === '') 
    ? 'block' : 'none';
}
