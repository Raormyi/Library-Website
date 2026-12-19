function returnBook(barcode) {
    fetch('returnbooks.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'barcode=' + encodeURIComponent(barcode)
    })
        .then(response => response.text()) // Read the response as text
        .then(data => {
            if (data.includes('Book returned successfully.')) {
                alert('The book returned successfully');
            } else {
                alert('The book could not be returned. It may have been returned already.');
            }
            window.location.href = 'returnbooks.php'; // Reload the page to show the updated history
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while returning the book.');
        });
}
