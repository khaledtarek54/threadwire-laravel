<?php

namespace Threadwire\Events;

/** instance.status: a number was linked, lost its link, or changed state. `data` has `instance_id` (also as `id`), `external_ref`, `status`, `phone` and `link_refused`. */
class InstanceStatusUpdated extends ThreadwireEvent {}
