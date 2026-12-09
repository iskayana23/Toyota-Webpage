<?php
function getUserLevelName($conn, $user_level_id) {
    $sql = "SELECT level_name FROM user_levels WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_level_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_level = $result->fetch_assoc();
    return $user_level ? $user_level['level_name'] : 'Unknown';
}

