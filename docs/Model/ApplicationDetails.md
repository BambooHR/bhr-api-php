# # ApplicationDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Application ID | [optional]
**applied_date** | **\DateTime** | ISO 8601 datetime when the application was submitted | [optional]
**status** | [**\BhrSdk\Model\ApplicationDetailsStatus**](ApplicationDetailsStatus.md) |  | [optional]
**rating** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**resume_file_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**cover_letter_file_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**attachment_count** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**attachments** | [**\BhrSdk\Model\ApplicationDetailsAttachmentsInner[]**](ApplicationDetailsAttachmentsInner.md) | List of attachments on this application, or null if none exist | [optional]
**moved_to** | **object[]** | List of applications this applicant was moved to, or null if not moved | [optional]
**moved_from** | **object[]** | List of applications this applicant was moved to, or null if not moved | [optional]
**also_considered_for_count** | **int** | Count of other job openings this applicant is also being considered for | [optional]
**duplicate_application_count** | **int** | Count of duplicate applications from this applicant | [optional]
**referred_by** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**desired_salary** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**comment_count** | **int** | Number of comments on this application | [optional]
**email_count** | **int** | Number of emails sent for this application | [optional]
**event_count** | **int** | Number of events associated with this application | [optional]
**questions_and_answers** | [**\BhrSdk\Model\ApplicationDetailsQuestionsAndAnswersInner[]**](ApplicationDetailsQuestionsAndAnswersInner.md) | List of custom application questions and the applicant&#39;s answers | [optional]
**application_references** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**applicant** | [**\BhrSdk\Model\ApplicationDetailsApplicant**](ApplicationDetailsApplicant.md) |  | [optional]
**job** | [**\BhrSdk\Model\ApplicationDetailsJob**](ApplicationDetailsJob.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
