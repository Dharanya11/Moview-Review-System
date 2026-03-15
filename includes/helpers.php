<?php
// Helper functions for star ratings
function generateStarRating($rating) {
    $stars = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $stars .= '<span class="star filled">★</span>';
        } else {
            $stars .= '<span class="star">☆</span>';
        }
    }
    return $stars;
}

function generateInteractiveStarRating($name, $value = 0) {
    $html = '<div class="star-rating" data-rating="' . $value . '">';
    for ($i = 1; $i <= 5; $i++) {
        $checked = $i == $value ? 'checked' : '';
        $html .= '<input type="radio" name="' . $name . '" value="' . $i . '" id="star' . $i . '" ' . $checked . '>';
        $html .= '<label for="star' . $i . '" class="star" data-value="' . $i . '">★</label>';
    }
    $html .= '</div>';
    return $html;
}

function calculateAverageRating($movie_id, $conn) {
    $result = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE movie_id = $movie_id AND rating > 0");
    $row = $result->fetch_assoc();
    return $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
}

function getMoviePoster($poster) {
    if ($poster && file_exists('uploads/' . $poster)) {
        return 'uploads/' . $poster;
    }
    return 'https://via.placeholder.com/300x450/1a1a1a/ffffff?text=No+Poster';
}
?>
