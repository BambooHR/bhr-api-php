# # TimeTrackingTimeTrackingImportV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Identifier for the import. | [optional]
**status** | **string** | Where the import is in its lifecycle. &#x60;DRAFT&#x60; imports have not been executed yet. | [optional]
**file_size** | **int** | Size of the stored file in bytes. | [optional]
**row_count** | **int** | Total number of data rows parsed out of the file. | [optional]
**error_row_count** | **int** | Number of rows currently failing validation. | [optional]
**column_mapping** | **array<string,int>** | BambooHR field name to zero-indexed CSV column position. Unmapped optional fields are omitted. | [optional]
**created_at** | **\DateTime** | When the import was created. | [optional]
**updated_at** | **\DateTime** | When the import was last modified. Null if it has not been modified since creation. | [optional]
**completed_at** | **\DateTime** | When the import was executed. Null while &#x60;DRAFT&#x60;, and for imports completed before completion times were recorded. | [optional]
**deleted_at** | **\DateTime** | When the import was soft-deleted. Null for active imports. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
