<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JobsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('jobs')->insert(array (
  0 => 
  array (
    'id' => 1,
    'queue' => 'default',
    'payload' => '{"uuid":"391886a8-6224-4f38-ba14-27935900dc23","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:14:\\"abin@gmail.com\\";s:8:\\"\\u0000*\\u0000email\\";s:14:\\"abin@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747146994,
    'created_at' => 1747146994,
  ),
  1 => 
  array (
    'id' => 2,
    'queue' => 'default',
    'payload' => '{"uuid":"d7667a80-a7bd-4d47-911b-b30ace25b7f9","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:5:\\"tintu\\";s:8:\\"\\u0000*\\u0000email\\";s:15:\\"tintu@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:14:\\"senior manager\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747148372,
    'created_at' => 1747148372,
  ),
  2 => 
  array (
    'id' => 3,
    'queue' => 'default',
    'payload' => '{"uuid":"73573222-9e12-4ced-9125-5568df1b3506","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:15:\\"admin@gmail.com\\";s:8:\\"\\u0000*\\u0000email\\";s:15:\\"admin@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:11:\\"super admin\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747148538,
    'created_at' => 1747148538,
  ),
  3 => 
  array (
    'id' => 4,
    'queue' => 'default',
    'payload' => '{"uuid":"84fed823-5fd9-4ec5-90a7-52edb723c6b3","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:3:\\"anu\\";s:8:\\"\\u0000*\\u0000email\\";s:13:\\"anu@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747403632,
    'created_at' => 1747403632,
  ),
  4 => 
  array (
    'id' => 5,
    'queue' => 'default',
    'payload' => '{"uuid":"6c9e2cf0-6300-4861-9a53-6f7b8874526e","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:7:\\"Chandhu\\";s:8:\\"\\u0000*\\u0000email\\";s:17:\\"chandhu@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747796011,
    'created_at' => 1747796011,
  ),
  5 => 
  array (
    'id' => 6,
    'queue' => 'default',
    'payload' => '{"uuid":"2752626c-8d9b-49e9-ad70-6195935f32df","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:4:\\"nijo\\";s:8:\\"\\u0000*\\u0000email\\";s:14:\\"nijo@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747811609,
    'created_at' => 1747811609,
  ),
  6 => 
  array (
    'id' => 7,
    'queue' => 'default',
    'payload' => '{"uuid":"feb7477c-c452-472f-8264-105885f1b939","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:4:\\"arun\\";s:8:\\"\\u0000*\\u0000email\\";s:14:\\"arun@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1747878267,
    'created_at' => 1747878267,
  ),
  7 => 
  array (
    'id' => 8,
    'queue' => 'default',
    'payload' => '{"uuid":"ad9cea34-b07a-46e4-8df3-201100e07e02","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:12:\\"testemployee\\";s:8:\\"\\u0000*\\u0000email\\";s:22:\\"testemployee@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748364484,
    'created_at' => 1748364484,
  ),
  8 => 
  array (
    'id' => 9,
    'queue' => 'default',
    'payload' => '{"uuid":"f0c1b3bf-24f6-443a-b7fc-040476dc225c","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:13:\\"testemployee2\\";s:8:\\"\\u0000*\\u0000email\\";s:23:\\"testemployee2@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748364914,
    'created_at' => 1748364914,
  ),
  9 => 
  array (
    'id' => 10,
    'queue' => 'default',
    'payload' => '{"uuid":"cd307b16-2f43-4898-9a28-fe147db285c8","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:4:\\"ammu\\";s:8:\\"\\u0000*\\u0000email\\";s:14:\\"ammu@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748440071,
    'created_at' => 1748440071,
  ),
  10 => 
  array (
    'id' => 11,
    'queue' => 'default',
    'payload' => '{"uuid":"db483362-4d1f-4c90-a703-475b76f0f1a7","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:7:\\"manager\\";s:8:\\"\\u0000*\\u0000email\\";s:17:\\"manager@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:14:\\"senior manager\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748440237,
    'created_at' => 1748440237,
  ),
  11 => 
  array (
    'id' => 12,
    'queue' => 'default',
    'payload' => '{"uuid":"fe3b632b-671d-49ac-8502-409636b7a680","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:4:\\"appu\\";s:8:\\"\\u0000*\\u0000email\\";s:14:\\"appu@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748442100,
    'created_at' => 1748442100,
  ),
  12 => 
  array (
    'id' => 13,
    'queue' => 'default',
    'payload' => '{"uuid":"68af38ca-8701-42da-87da-7958a5a6bd55","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:14:\\"test employee3\\";s:8:\\"\\u0000*\\u0000email\\";s:19:\\"employee3@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:6:\\"employ\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748443718,
    'created_at' => 1748443718,
  ),
  13 => 
  array (
    'id' => 14,
    'queue' => 'default',
    'payload' => '{"uuid":"2a2bd93d-59fb-45b4-a0e9-d7fc2c4a3d51","displayName":"App\\\\Jobs\\\\NewUserJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":null,"maxExceptions":null,"failOnTimeout":false,"backoff":null,"timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\NewUserJob","command":"O:19:\\"App\\\\Jobs\\\\NewUserJob\\":4:{s:7:\\"\\u0000*\\u0000name\\";s:8:\\"manager2\\";s:8:\\"\\u0000*\\u0000email\\";s:18:\\"manager2@gmail.com\\";s:11:\\"\\u0000*\\u0000password\\";s:3:\\"123\\";s:8:\\"\\u0000*\\u0000roles\\";s:14:\\"senior manager\\";}"}}',
    'attempts' => 0,
    'reserved_at' => NULL,
    'available_at' => 1748443748,
    'created_at' => 1748443748,
  ),
));
    }
}