<?php
/**
 * Hirang Pilipino – Database Connection & Mock Data
 */

function getBarangayData() {
    return [
        [
            "name" => "Barangay 1",
            "total" => "3,240",
            "precincts" => "18/20",
            "type" => "barangay",
            "candidates" => [
                ["name" => "Maria Reyes",    "pos" => "Punong Brgy", "votes" => 980, "color" => "#CE1126"],
                ["name" => "Jose Santos",    "pos" => "Kagawad",     "votes" => 740, "color" => "#0038A8"],
                ["name" => "Ana Cruz",       "pos" => "Kagawad",     "votes" => 620, "color" => "#FCD116"],
            ]
        ],
        [
            "name" => "Barangay 1 (SK)",
            "total" => "1,120",
            "precincts" => "18/20",
            "type" => "sk",
            "candidates" => [
                ["name" => "Pedro Dela Cruz","pos" => "SK Chair",    "votes" => 360, "color" => "#0038A8"],
                ["name" => "Juan Luna",      "pos" => "SK Kagawad",  "votes" => 280, "color" => "#CE1126"],
            ]
        ],
        [
            "name" => "Barangay 2",
            "total" => "2,875",
            "precincts" => "14/20",
            "type" => "barangay",
            "candidates" => [
                ["name" => "Linda Manalo",  "pos" => "Punong Brgy", "votes" => 870, "color" => "#CE1126"],
                ["name" => "Ben Torres",    "pos" => "Kagawad",     "votes" => 660, "color" => "#0038A8"],
            ]
        ],
        [
            "name" => "Barangay 2 (SK)",
            "total" => "950",
            "precincts" => "14/20",
            "type" => "sk",
            "candidates" => [
                ["name" => "Danny Lim",     "pos" => "SK Chair",    "votes" => 410, "color" => "#0038A8"],
                ["name" => "Elena Garcia",  "pos" => "SK Kagawad",  "votes" => 345, "color" => "#CE1126"],
            ]
        ],
        [
            "name" => "Barangay 3",
            "total" => "1,990",
            "precincts" => "9/20",
            "type" => "barangay",
            "candidates" => [
                ["name" => "Fernando Ramos",  "pos" => "Punong Brgy", "votes" => 640, "color" => "#CE1126"],
                ["name" => "Grace Navarro",   "pos" => "Kagawad",     "votes" => 510, "color" => "#0038A8"],
            ]
        ],
        [
            "name" => "Barangay 3 (SK)",
            "total" => "680",
            "precincts" => "9/20",
            "type" => "sk",
            "candidates" => [
                ["name" => "Imelda Villanueva","pos" => "SK Chair",    "votes" => 250, "color" => "#0038A8"],
                ["name" => "Jose Domingo",    "pos" => "SK Kagawad",  "votes" => 160, "color" => "#CE1126"],
            ]
        ],
    ];
}

function getInitials($name) {
    $parts = explode(' ', trim($name));
    $initials = '';
    foreach ($parts as $part) {
        if (!empty($part)) $initials .= strtoupper($part[0]);
    }
    return substr($initials, 0, 2);
}
?>
