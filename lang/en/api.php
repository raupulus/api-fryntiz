<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| API V2 envelope messages
|--------------------------------------------------------------------------
|
| See the Spanish file for the rationale. The locale is picked by
| `App\Http\Middleware\SetLocale` from `Accept-Language` or `?lang=`.
|
*/

return [
    'unauthenticated' => 'Unauthenticated',
    'forbidden' => 'You are not authorized to perform this action',
    'not_found' => 'Resource not found',
    'method_not_allowed' => 'Method not allowed',
    'validation_failed' => 'The given data was invalid.',
    'server_error' => 'Internal server error',
    'too_many_requests' => 'Too many requests. Please try again later.',
    'payload_too_large' => 'The request body is too large',
    'endpoint_not_found' => 'API V2 - Endpoint not found',
    'v1_gone' => 'API V1 is deprecated and has been removed. Please update your clients to API V2.',
    'content_collection_not_found' => 'The requested collection is not registered in this instance.',
    'content_conflict' => 'A content entry with that slug already exists in the specified platform.',
    'content_created' => 'Content entry created successfully.',
    'content_updated' => 'Content entry updated successfully.',
    'content_page_locked' => 'The page is currently locked by another editor.',
    'media_uploaded' => 'Media file uploaded successfully.',
    'media_updated' => 'Media file metadata updated successfully.',
    'media_replaced' => 'Image replaced successfully keeping its identifier.',
    'media_invalid' => 'The uploaded file does not have a permitted safe format or exceeds allowed limits.',
    'validation_file_not_found' => 'The referenced file does not exist.',
    'validation_file_forbidden' => 'You do not have permission to link this private file.',
    'validation_file_must_be_image' => 'The referenced file must be a valid image.',
    'validation_file_missing_on_disk' => 'The referenced file is not available on disk.',
];
