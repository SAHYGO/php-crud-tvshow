<?php

declare(strict_types=1);

use Html\Form\tvShowForm;


try {
    $tvShowForm = new TVShowForm();
    $tvShowForm->setEntityFromQueryString();
    $tvShowForm->getTvShow()->save();

    header("Location: /");
    exit();

} catch (\Exception\ParameterException) {
    http_response_code(400);
}catch (Exception) {
    http_response_code(500);
}