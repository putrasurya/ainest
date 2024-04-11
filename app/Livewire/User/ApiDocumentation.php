<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ApiDocumentation extends Component
{
    public string $selected = '/v1/list/my';
    public $rr = [];

    public $endpoints = [
        ['method' => 'get', 'uri' => '/v1/list/my'],
        ['method' => 'get', 'uri' => '/v1/list/favorite'],
        ['method' => 'get', 'uri' => '/v1/list/explore'],
        ['method' => 'get', 'uri' => '/v1/list/explore/tag'],
        ['method' => 'get', 'uri' => '/v1/list/saved_tags'],
        ['method' => 'post', 'uri' => '/v1/ai/use'],
        ['method' => 'get', 'uri' => '/v1/ai/history'],
        ['method' => 'get', 'uri' => '/v1/ai/result'],
        ['method' => 'patch', 'uri' => '/v1/ai/result/flag_set'],
        ['method' => 'patch', 'uri' => '/v1/ai/result/flag_unset'],
        ['method' => 'post', 'uri' => '/v1/ai/result/save_to_workbook'],
        ['method' => 'post', 'uri' => '/v1/ai/result/save_to_gallery'],
        ['method' => 'get', 'uri' => '/v1/ai/discussion'],
        ['method' => 'post', 'uri' => '/v1/ai/discussion/like_set'],
        ['method' => 'post', 'uri' => '/v1/ai/discussion/like_unset'],
        ['method' => 'post', 'uri' => '/v1/ai/discussion/reply'],
        ['method' => 'get', 'uri' => '/v1/workbook'],
        ['method' => 'post', 'uri' => '/v1/workbook/update'],
        ['method' => 'delete', 'uri' => '/v1/workbook/delete'],
        ['method' => 'patch', 'uri' => '/v1/workbook/bookmark_set'],
        ['method' => 'patch', 'uri' => '/v1/workbook/bookmark_unset'],
        ['method' => 'get', 'uri' => '/v1/gallery'],
        ['method' => 'get', 'uri' => '/v1/token'],
    ];

    public function selecting(string $uri)
    {
        $this->selected = $uri;
    }

    public function render()
    {
        return view('livewire.user.api-documentation');
    }

    public function mount()
    {
        $this->rr = [
            '/v1/list/my' => [
                'url' => url('api/v1/list/my'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all the AI that you've created"),
                'bodyparams' => [],
                'queryparams' => [
                    ['page', 1, 'integer', 'optional'],
                    ['limit', 10, 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":8,"title":"Ask anything","description":"Use this AI to ask anything","ai_type":"text","input_name":["question"],"input_label":["What is your question?"],"input_type":["textarea"],"input_options":[""],"chat_training":null,"is_featured":null,"deleted_at":null,"created_at":"2024-04-08T22:06:46.000000Z","updated_at":"2024-04-08T22:06:46.000000Z","user_id":1,"is_private":false,"can_use_image":false,"ai_agent_name":"AI","author":{"id":1,"name":"John Doe","username":"john","email":"j.doe@example.com","email_verified_at":null,"two_factor_confirmed_at":null,"current_team_id":null,"profile_photo_path":null,"created_at":"2024-02-04T05:12:38.000000Z","updated_at":"2024-04-09T19:03:58.000000Z","social":null,"deleted_at":null,"profile_photo_url":"https://ui-avatars.com/api/?name=J+D&color=7F9CF5&background=EBF4FF"},"tags":[],"metrics":{"total_favorite":1,"total_used":1,"latest_used_timestamp":"2024-04-08T22:07:08.000000Z","prompt_id":8}}],"first_page_url":"http://localhost:8000/api/v1/list/my?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/list/my?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/list/my?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/list/my","per_page":10,"prev_page_url":null,"to":1,"total":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/list/favorite' => [
                'url' => url('api/v1/list/favorite'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all the AI that you've favorited"),
                'bodyparams' => [],
                'queryparams' => [
                    ['page', 1, 'integer', 'optional'],
                    ['limit', 10, 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":8,"title":"Ask anything","description":"Use this AI to ask anything","ai_type":"text","input_name":["question"],"input_label":["What is your question?"],"input_type":["textarea"],"input_options":[""],"chat_training":null,"is_featured":null,"deleted_at":null,"created_at":"2024-04-08T22:06:46.000000Z","updated_at":"2024-04-08T22:06:46.000000Z","user_id":1,"is_private":false,"can_use_image":false,"ai_agent_name":"AI","author":{"id":1,"name":"John Doe","username":"john","email":"j.doe@example.com","email_verified_at":null,"two_factor_confirmed_at":null,"current_team_id":null,"profile_photo_path":null,"created_at":"2024-02-04T05:12:38.000000Z","updated_at":"2024-04-09T19:03:58.000000Z","social":null,"deleted_at":null,"profile_photo_url":"https://ui-avatars.com/api/?name=J+D&color=7F9CF5&background=EBF4FF"},"tags":[],"metrics":{"total_favorite":1,"total_used":1,"latest_used_timestamp":"2024-04-08T22:07:08.000000Z","prompt_id":8}}],"first_page_url":"http://localhost:8000/api/v1/list/my?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/list/my?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/list/my?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/list/my","per_page":10,"prev_page_url":null,"to":1,"total":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/list/explore' => [
                'url' => url('api/v1/list/explore'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all public AI created by you and other users"),
                'bodyparams' => [],
                'queryparams' => [
                    ['page', 1, 'integer', 'optional'],
                    ['limit', 10, 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":8,"title":"Ask anything","description":"Use this AI to ask anything","ai_type":"text","input_name":["question"],"input_label":["What is your question?"],"input_type":["textarea"],"input_options":[""],"chat_training":null,"is_featured":null,"deleted_at":null,"created_at":"2024-04-08T22:06:46.000000Z","updated_at":"2024-04-08T22:06:46.000000Z","user_id":1,"is_private":false,"can_use_image":false,"ai_agent_name":"AI","author":{"id":1,"name":"John Doe","username":"john","email":"j.doe@example.com","email_verified_at":null,"two_factor_confirmed_at":null,"current_team_id":null,"profile_photo_path":null,"created_at":"2024-02-04T05:12:38.000000Z","updated_at":"2024-04-09T19:03:58.000000Z","social":null,"deleted_at":null,"profile_photo_url":"https://ui-avatars.com/api/?name=J+D&color=7F9CF5&background=EBF4FF"},"tags":[],"metrics":{"total_favorite":1,"total_used":1,"latest_used_timestamp":"2024-04-08T22:07:08.000000Z","prompt_id":8}}],"first_page_url":"http://localhost:8000/api/v1/list/my?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/list/my?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/list/my?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/list/my","per_page":10,"prev_page_url":null,"to":1,"total":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/list/explore/tag' => [
                'url' => url('api/v1/list/explore/tag'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all public AI created by you and other users filtered by tag"),
                'bodyparams' => [],
                'queryparams' => [
                    ['tag', '', 'string', 'required'],
                    ['page', 1, 'integer', 'optional'],
                    ['limit', 10, 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":8,"title":"Ask anything","description":"Use this AI to ask anything","ai_type":"text","input_name":["question"],"input_label":["What is your question?"],"input_type":["textarea"],"input_options":[""],"chat_training":null,"is_featured":null,"deleted_at":null,"created_at":"2024-04-08T22:06:46.000000Z","updated_at":"2024-04-08T22:06:46.000000Z","user_id":1,"is_private":false,"can_use_image":false,"ai_agent_name":"AI","author":{"id":1,"name":"John Doe","username":"john","email":"j.doe@example.com","email_verified_at":null,"two_factor_confirmed_at":null,"current_team_id":null,"profile_photo_path":null,"created_at":"2024-02-04T05:12:38.000000Z","updated_at":"2024-04-09T19:03:58.000000Z","social":null,"deleted_at":null,"profile_photo_url":"https://ui-avatars.com/api/?name=J+D&color=7F9CF5&background=EBF4FF"},"tags":[],"metrics":{"total_favorite":1,"total_used":1,"latest_used_timestamp":"2024-04-08T22:07:08.000000Z","prompt_id":8}}],"first_page_url":"http://localhost:8000/api/v1/list/my?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/list/my?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/list/my?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/list/my","per_page":10,"prev_page_url":null,"to":1,"total":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/list/saved_tags' => [
                'url' => url('api/v1/list/saved_tags'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all tags saved by you"),
                'queryparams' => [],
                'bodyparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('[{"id":11,"tag":"painting"},{"id":12,"tag":"blogging"}]'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/use' => [
                'url' => url('api/v1/ai/use'),
                'method' => 'post',
                'request_body' => __('form-data'),
                'description' => __("Use an AI, both content generator and image generator use this endpoint"),
                'queryparams' => [],
                'bodyparams' => [
                    ['prompt_id', '', 'integer', 'required'],
                    ['input_name_1', '', 'string', 'required'],
                    ['input_name_2', '', 'string', 'required'],
                    ['input_name_3', '', 'string', 'required'],
                    ['input_name_N', '', 'string', 'required'],
                    ['image_upload', '', 'file', 'conditional. this is only required if platform using a GPT Vision model and the AI has turned on upload image'],
                    ['image_size', '', '256x256|512x512|1024x1024', 'conditional. this is only required if you are using an image generator AI']
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"gpt_model":"gpt-4-1106-vision-preview","result":"The image you&#039;ve provided displays an icon or illustration of a hand with fingers curled inwards as if making a fist or gripping something. There is one hand depicted in this image.","image_dimension":null,"total_words":32,"total_tokens":330,"tokens_prompt":294,"tokens_completion":36,"completion_finish_reason":"stop","user_input_log":{"question":"is it a hand in this picture? how many hand in there?","__image_upload__":"http://localhost:8000/storage/images/user/1/lTvuZbNmbUkH1VWhoXHh6SoHL36YtWd7ZhxR9Zmc.png"},"user_id":1,"prompt_id":2,"conversation_is_open":false,"id":"01hv01mwtbtg9a80zr3g74736g","updated_at":"2024-04-08T23:45:42.000000Z","created_at":"2024-04-08T23:45:42.000000Z"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/history' => [
                'url' => url('api/v1/ai/history'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch usage history of the AI"),
                'bodyparams' => [],
                'queryparams' => [
                    ['prompt_id', '', 'integer', 'required'],
                    ['page', 1, 'integer', 'optional'],
                    ['limit', 10, 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":"01hnswx90vdtg22qjkzcdnjqtj","gpt_model":"gpt-4-1106-vision-preview","result":"The time shown on the clock is approximately 10:08. The hour handThe hour hand is just past the 10, and the minute hand is on the 8, indicating that the time is 10:08.","image_dimension":null,"total_words":28,"total_tokens":2479,"tokens_prompt":2433,"tokens_completion":46,"completion_finish_reason":"stop","user_input_log":{"asdf":"what time is it?"},"deleted_at":null,"created_at":"2024-02-04T11:08:58.000000Z","updated_at":"2024-02-04T11:08:58.000000Z","user_id":1,"prompt_id":2,"conversation_is_open":false,"marked":false}],"first_page_url":"http://localhost:8000/api/v1/ai/history?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/ai/history?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/ai/history?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/ai/history","per_page":10,"prev_page_url":null,"to":1,"total":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/result' => [
                'url' => url('api/v1/ai/result'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch result of an AI given by result_id"),
                'bodyparams' => [],
                'queryparams' => [
                    ['result_id', '', 'string', 'required'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"gpt_model":"gpt-4-1106-vision-preview","result":"The image you&#039;ve provided displays an icon or illustration of a hand with fingers curled inwards as if making a fist or gripping something. There is one hand depicted in this image.","image_dimension":null,"total_words":32,"total_tokens":330,"tokens_prompt":294,"tokens_completion":36,"completion_finish_reason":"stop","user_input_log":{"question":"is it a hand in this picture? how many hand in there?","__image_upload__":"http:\/\/localhost:8000\/storage\/images\/user\/1\/lTvuZbNmbUkH1VWhoXHh6SoHL36YtWd7ZhxR9Zmc.png"},"user_id":1,"prompt_id":2,"conversation_is_open":false,"marked":false,"id":"01hv01mwtbtg9a80zr3g74736g","updated_at":"2024-04-08T23:45:42.000000Z","created_at":"2024-04-08T23:45:42.000000Z"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/result/flag_set' => [
                'url' => url('api/v1/ai/result/flag_set'),
                'method' => 'patch',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Set flag to the result as marked"),
                'bodyparams' => [
                    ['result_id', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"gpt_model":"gpt-4-1106-vision-preview","result":"The image you&#039;ve provided displays an icon or illustration of a hand with fingers curled inwards as if making a fist or gripping something. There is one hand depicted in this image.","image_dimension":null,"total_words":32,"total_tokens":330,"tokens_prompt":294,"tokens_completion":36,"completion_finish_reason":"stop","user_input_log":{"question":"is it a hand in this picture? how many hand in there?","__image_upload__":"http:\/\/localhost:8000\/storage\/images\/user\/1\/lTvuZbNmbUkH1VWhoXHh6SoHL36YtWd7ZhxR9Zmc.png"},"user_id":1,"prompt_id":2,"conversation_is_open":false,"marked":true,"id":"01hv01mwtbtg9a80zr3g74736g","updated_at":"2024-04-08T23:45:42.000000Z","created_at":"2024-04-08T23:45:42.000000Z"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/result/flag_unset' => [
                'url' => url('api/v1/ai/result/flag_unset'),
                'method' => 'patch',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Unset flag from the result also remove marking"),
                'bodyparams' => [
                    ['result_id', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"gpt_model":"gpt-4-1106-vision-preview","result":"The image you&#039;ve provided displays an icon or illustration of a hand with fingers curled inwards as if making a fist or gripping something. There is one hand depicted in this image.","image_dimension":null,"total_words":32,"total_tokens":330,"tokens_prompt":294,"tokens_completion":36,"completion_finish_reason":"stop","user_input_log":{"question":"is it a hand in this picture? how many hand in there?","__image_upload__":"http:\/\/localhost:8000\/storage\/images\/user\/1\/lTvuZbNmbUkH1VWhoXHh6SoHL36YtWd7ZhxR9Zmc.png"},"user_id":1,"prompt_id":2,"conversation_is_open":false,"marked":false,"id":"01hv01mwtbtg9a80zr3g74736g","updated_at":"2024-04-08T23:45:42.000000Z","created_at":"2024-04-08T23:45:42.000000Z"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/result/save_to_workbook' => [
                'url' => url('api/v1/ai/result/save_to_workbook'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Save result from the content generator to workbook"),
                'bodyparams' => [
                    ['result_id', '', 'string', 'required'],
                    ['title', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"title":"Time shown in picture","content":"The time shown on the clock in the picture is 10:10.","user_id":1,"prompt_id":2,"id":"01hv2f0xxcv8vx3sjnw5by55rx","updated_at":"2024-04-09T22:17:57.000000Z","created_at":"2024-04-09T22:17:57.000000Z"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/result/save_to_gallery' => [
                'url' => url('api/v1/ai/result/save_to_gallery'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Save result from image generator to gallery"),
                'bodyparams' => [
                    ['result_id', '', 'string', 'required'],
                    ['name', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"name":"an image of time","url":"http://localhost:8000/storage/generated-images/1/LjoB4vE4VGcvo6tBX3HZ9EmRG-2024-02-04.png","size":"512x512","user_id":1,"prompt_id":3,"updated_at":"2024-04-09T22:17:00.000000Z","created_at":"2024-04-09T22:17:00.000000Z","id":3}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/discussion' => [
                'url' => url('api/v1/ai/discussion'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch discussion"),
                'queryparams' => [
                    ['prompt_id', '', 'integer', 'required'],
                    ['page', '1', 'integer', 'optional'],
                    ['limit', '10', 'integer', 'optional'],
                    ['sort_date', 'desc', 'asc|desc', 'optional'],
                    ['parent_id', '', 'string', 'optional. set this if you want to fetch the replies from a comment'],
                ],
                'bodyparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":"01hv005hwxj91s59aem26gcw1y","comment":"Nullam in justo ac tortor dapibus maximus. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc elementum molestie turpis, tempus efficitur nibh consectetur quis.","parent_id":null,"created_at":"2024-04-08T23:19:51.000000Z","updated_at":"2024-04-08T23:19:51.000000Z","user_id":1,"prompt_id":2,"total_replies":1,"total_likes":1},{"id":"01hpe3eymy153z0vpwyck69jmf","comment":"Etiam fringilla tellus et ante malesuada tempor. In at accumsan ante. Morbi finibus ligula sit amet nulla condimentum, et faucibus mauris accumsan","parent_id":null,"created_at":"2024-02-12T07:28:18.000000Z","updated_at":"2024-02-12T07:28:18.000000Z","user_id":1,"prompt_id":2,"total_replies":0,"total_likes":1},{"id":"01hpcmnb4m44k79zy3pm4v8qvm","comment":"Fusce venenatis turpis quis justo pulvinar elementum. Nulla imperdiet luctus odio, sed molestie nisi pretium sollicitudin. In tincidunt fermentum mi vel maximus","parent_id":null,"created_at":"2024-02-11T17:50:24.000000Z","updated_at":"2024-02-11T17:50:24.000000Z","user_id":1,"prompt_id":2,"total_replies":2,"total_likes":0}],"first_page_url":"http://localhost:8000/api/v1/ai/discussion?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/ai/discussion?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/ai/discussion?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/ai/discussion","per_page":10,"prev_page_url":null,"to":3,"total":3}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/discussion/like_set' => [
                'url' => url('api/v1/ai/discussion/like_set'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Like a comment"),
                'bodyparams' => [
                    ['discussion_id', '', 'string', 'required']
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":"01hv005hwxj91s59aem26gcw1y","comment":"I like your AI","parent_id":null,"created_at":"2024-04-08T23:19:51.000000Z","updated_at":"2024-04-08T23:19:51.000000Z","user_id":1,"prompt_id":2,"total_likes":1,"total_replies":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/discussion/like_unset' => [
                'url' => url('api/v1/ai/discussion/like_unset'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Like a comment"),
                'bodyparams' => [
                    ['discussion_id', '', 'string', 'required']
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":"01hv005hwxj91s59aem26gcw1y","comment":"I like your AI","parent_id":null,"created_at":"2024-04-08T23:19:51.000000Z","updated_at":"2024-04-08T23:19:51.000000Z","user_id":1,"prompt_id":2,"total_likes":0,"total_replies":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/ai/discussion/reply' => [
                'url' => url('api/v1/ai/discussion/reply'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json or application/json'),
                'description' => __("Like a comment"),
                'bodyparams' => [
                    ['prompt_id', '', 'integer', 'required'],
                    ['comment', '', 'string', 'required'],
                    ['parent_id', '', 'string', 'optional. (discussion_id) set this only if you want to reply a comment'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"prompt_id":2,"parent_id":null,"comment":"I like your AI","user_id":1,"id":"01hv58737gctqxp3rzngqvwzps","updated_at":"2024-04-11T00:16:42.000000Z","created_at":"2024-04-11T00:16:42.000000Z","total_likes":0,"total_replies":0}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/workbook' => [
                'url' => url('api/v1/workbook'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch all workbook"),
                'bodyparams' => [],
                'queryparams' => [
                    ['page', '1', 'integer', 'optional'],
                    ['limit', '10', 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":"01hv2f0xxcv8vx3sjnw5by55rx","title":"Workbook title","content":"The time shown on the clock in the picture is 10:10.","deleted_at":null,"created_at":"2024-04-09T22:17:57.000000Z","updated_at":"2024-04-09T22:17:57.000000Z","user_id":1,"prompt_id":2,"bookmarked":false},{"id":"01htqx3whx7a0xk2ahyezfchjh","title":"Workbook title","content":"I&#039;m sorry, but I couldn&#039;t understand your command. Can you please provide more clarity or context?","deleted_at":null,"created_at":"2024-04-05T19:52:35.000000Z","updated_at":"2024-04-05T19:52:35.000000Z","user_id":1,"prompt_id":2,"bookmarked":false},{"id":"01ht8s2cv42wvh0s1pj0y1ba2j","title":"Please provide more information","content":"It seems like you might have made a typing error. Please provide more information so I can assist you better.","deleted_at":null,"created_at":"2024-03-30T22:53:16.000000Z","updated_at":"2024-04-04T02:37:45.000000Z","user_id":1,"prompt_id":2,"bookmarked":false}],"first_page_url":"http://localhost:8000/api/v1/workbook?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/workbook?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/workbook?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/workbook","per_page":10,"prev_page_url":null,"to":3,"total":3}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/workbook/update' => [
                'url' => url('api/v1/workbook/update'),
                'method' => 'post',
                'request_body' => __('form-data, or text/json, or application/json'),
                'description' => __("Update a workbook"),
                'bodyparams' => [
                    ['workbook_id', '', 'string', 'required'],
                    ['title', '', 'string', 'required'],
                    ['content', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":"01hv2f0xxcv8vx3sjnw5by55rx","title":"Time shown in picture","content":"The time shown on the clock in the picture is 10:10.","deleted_at":null,"created_at":"2024-04-09T22:17:57.000000Z","updated_at":"2024-04-11T00:19:17.000000Z","user_id":1,"prompt_id":2,"bookmarked":false}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/workbook/delete' => [
                'url' => url('api/v1/workbook/delete'),
                'method' => 'delete',
                'request_body' => __('-'),
                'description' => __("Delete a workbook"),
                'bodyparams' => [],
                'queryparams' => [
                    ['workbook_id', '', 'string', 'required'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"message":"Workbook deleted"}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/workbook/bookmark_set' => [
                'url' => url('api/v1/workbook/bookmark_set'),
                'method' => 'patch',
                'request_body' => __('form-data, or text/json, or application/json'),
                'description' => __("Set bookmark to a workbook"),
                'bodyparams' => [
                    ['workbook_id', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":"01hpe394fj589rqf37qk2ae89g","title":"Workbook title","content":"The clock shows that the time is approximately 10:08. The minute handis pointing just beyond the 8, indicating it&#039;s a little past 10:08. The hour hand is positioned slightly past the 10, closer tothe 11, which confirms it&#039;s just past 10:08.","deleted_at":null,"created_at":"2024-02-12T07:25:07.000000Z","updated_at":"2024-04-11T00:20:58.000000Z","user_id":1,"prompt_id":2,"bookmarked":true}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/workbook/bookmark_unset' => [
                'url' => url('api/v1/workbook/bookmark_unset'),
                'method' => 'patch',
                'request_body' => __('form-data, or text/json, or application/json'),
                'description' => __("Unset bookmark from a workbook"),
                'bodyparams' => [
                    ['workbook_id', '', 'string', 'required'],
                ],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":"01hpe394fj589rqf37qk2ae89g","title":"Workbook title","content":"The clock shows that the time is approximately 10:08. The minute handis pointing just beyond the 8, indicating it&#039;s a little past 10:08. The hour hand is positioned slightly past the 10, closer tothe 11, which confirms it&#039;s just past 10:08.","deleted_at":null,"created_at":"2024-02-12T07:25:07.000000Z","updated_at":"2024-04-11T00:20:58.000000Z","user_id":1,"prompt_id":2,"bookmarked":false}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/gallery' => [
                'url' => url('api/v1/gallery'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Fetch gallery"),
                'bodyparams' => [],
                'queryparams' => [
                    ['page', '1', 'integer', 'optional'],
                    ['limit', '10', 'integer', 'optional'],
                ],
                'ex_response' => strip_tags(json_encode(json_decode('{"current_page":1,"data":[{"id":3,"name":"Cat riding a bike","url":"http://localhost:8000/storage/generated-images/1/LjoB4vE4VGcvo6tBX3HZ9EmRG-2024-02-04.png","size":"512x512","deleted_at":null,"created_at":"2024-04-09T22:17:00.000000Z","updated_at":"2024-04-09T22:17:00.000000Z","user_id":1,"prompt_id":3},{"id":2,"name":"An astronaut walking on the moon","url":"http://localhost:8000/storage/generated-images/1/LjoB4vE4VGcvo6tBX3HZ9EmRG-2024-02-04.png","size":"512x512","deleted_at":null,"created_at":"2024-04-08T22:58:49.000000Z","updated_at":"2024-04-08T22:58:49.000000Z","user_id":1,"prompt_id":3},{"id":1,"name":"Monas Jakarta","url":"http://localhost:8000/storage/generated-images/1/uSlX4GkO9nojSdnZ3etj8sKo2-2024-02-11.png","size":"256x256","deleted_at":null,"created_at":"2024-02-11T18:25:47.000000Z","updated_at":"2024-02-11T18:25:47.000000Z","user_id":1,"prompt_id":3}],"first_page_url":"http://localhost:8000/api/v1/gallery?page=1","from":1,"last_page":1,"last_page_url":"http://localhost:8000/api/v1/gallery?page=1","links":[{"url":null,"label":"pagination.previous","active":false},{"url":"http://localhost:8000/api/v1/gallery?page=1","label":"1","active":true},{"url":null,"label":"pagination.next","active":false}],"next_page_url":null,"path":"http://localhost:8000/api/v1/gallery","per_page":10,"prev_page_url":null,"to":3,"total":3}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
            '/v1/token' => [
                'url' => url('api/v1/token'),
                'method' => 'get',
                'request_body' => __('-'),
                'description' => __("Get info about remaining token"),
                'bodyparams' => [],
                'queryparams' => [],
                'ex_response' => strip_tags(json_encode(json_decode('{"id":1,"token":8773,"user_id":1}'), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ],
        ];
    }
}
