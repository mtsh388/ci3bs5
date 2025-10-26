<div class="card">
  <div class="card-header">
    <h5 class="card-title"><?php
                            $last = array_key_last($breadcrumb);
                            foreach ($breadcrumb as $name => $link):
                              if ($link) echo '<a href="' . $link . '">' . $name . '</a>';
                              else echo $name;
                              if ($name !== $last) echo ' / ';
                            endforeach;
                            ?></h5>
  </div>