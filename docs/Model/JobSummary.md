# # JobSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Job opening ID | [optional]
**title** | [**\BhrSdk\Model\ApplicationDetailsJobTitle**](ApplicationDetailsJobTitle.md) |  | [optional]
**posted_date** | **\DateTime** | ISO 8601 datetime when the job opening was posted | [optional]
**location** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**department** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**status** | [**\BhrSdk\Model\JobSummaryStatus**](JobSummaryStatus.md) |  | [optional]
**hiring_lead** | **object** | Populated when a Mercer benchmark is linked to this job/location. | [optional]
**new_applicants_count** | **int** | Number of applicants in &#39;New&#39; status | [optional]
**active_applicants_count** | **int** | Number of applicants in an active status | [optional]
**total_applicants_count** | **int** | Total number of applicants | [optional]
**posting_url** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
