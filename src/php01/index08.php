<?php

$people = [
  ["Taro", 25, 'men'],
  ['Jiro', 20, 'men'],
  ['hanako', 16, 'women'],
  ['kanako', 22, 'women']
];

foreach ($people as $person) {
  echo $person[0] . '(' . $person[1] . '歳' . $person[2] . ')'. '<br />';
}

// echo $people[0][0] . '(' . $people[0][1] . '歳' . $people[0][2] . ')'. '<br />';
// echo $people[1][0] . '(' . $people[1][1] . '歳' . $people[1][2] . ')'. '<br />';
// echo $people[2][0] . '(' . $people[2][1] . '歳' . $people[2][2] . ')'. '<br />';
// echo $people[3][0] . '(' . $people[3][1] . '歳' . $people[3][2] . ')'. '<br />';