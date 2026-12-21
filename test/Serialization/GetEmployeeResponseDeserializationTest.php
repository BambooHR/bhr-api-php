<?php
/**
 * GetEmployeeResponseDeserializationTest
 * PHP version 8.5
 *
 * getEmployee() used to return only firstName and lastName: the response model named
 * just those fields and the serializer drops keys a model does not declare. These cover
 * the template behaviour that fixes it (templates-php/ObjectSerializer.mustache and
 * model_generic.mustache): unnamed fields are kept, union-typed values stay plain, and
 * absent fields are not serialized as null.
 *
 * @category Class
 * @package  BhrSdk\Test\Serialization
 * @author   BambooHR
 * @link     https://www.bamboohr.com/api/documentation/
 */

namespace BhrSdk\Test\Serialization;

use BhrSdk\Model\Employee;
use BhrSdk\Model\GetEmployeeResponse;
use BhrSdk\ObjectSerializer;
use PHPUnit\Framework\TestCase;

class GetEmployeeResponseDeserializationTest extends TestCase {
	private const RESPONSE = '{"id":"390","firstName":"Lena","lastName":"Abdou","displayName":"Lena Abdou",'
		. '"hireDate":"2020-01-15","employeeNumber":"1042","jobTitle":"Engineer","department":"R&D",'
		. '"preferredName":null,"customShirtSize":"M","customTags":["a","b"]}';

	private function deserialize(): GetEmployeeResponse {
		$model = ObjectSerializer::deserialize(json_decode(self::RESPONSE), '\BhrSdk\Model\GetEmployeeResponse', []);
		$this->assertInstanceOf(GetEmployeeResponse::class, $model);

		return $model;
	}

	public function testNamedFieldsAreScalarValues(): void {
		$employee = $this->deserialize();

		$this->assertSame('390', $employee->getId());
		$this->assertSame('Lena', $employee->getFirstName());
		$this->assertSame('Abdou', $employee->getLastName());
		$this->assertSame('2020-01-15', $employee->getHireDate());
		$this->assertSame('1042', $employee->getEmployeeNumber());
		$this->assertSame('R&D', $employee->getDepartment());
	}

	public function testFieldsTheSchemaDoesNotNameAreKept(): void {
		$employee = $this->deserialize();

		$this->assertSame(
			[
				'displayName' => 'Lena Abdou',
				'jobTitle' => 'Engineer',
				'customShirtSize' => 'M',
				'customTags' => ['a', 'b'],
			],
			$employee->getAdditionalProperties()
		);
		$this->assertSame('Lena Abdou', $employee->getAdditionalProperty('displayName'));
		$this->assertNull($employee->getAdditionalProperty('notReturned'));
		$this->assertSame('Engineer', $employee['jobTitle']);
		$this->assertTrue(isset($employee['customShirtSize']));
		$this->assertFalse(isset($employee['notReturned']));
	}

	public function testArrayAccessAcceptsApiAndPropertyNames(): void {
		$employee = $this->deserialize();

		$this->assertSame('Lena', $employee['firstName']);
		$this->assertSame('Lena', $employee['first_name']);
		$this->assertTrue(isset($employee['hireDate']));
		$this->assertFalse(isset($employee['middleName']));

		$employee['lastName'] = 'Smith';
		$this->assertSame('Smith', $employee->getLastName());
	}

	public function testOmittedFieldsAreNotSerializedButExplicitNullsAre(): void {
		$encoded = json_decode((string) json_encode($this->deserialize()), true);

		$expected = json_decode(self::RESPONSE, true);
		ksort($expected);
		ksort($encoded);
		$this->assertSame($expected, $encoded);
		$this->assertArrayNotHasKey('middleName', $encoded);
	}

	public function testAdditionalPropertiesAreSentOnRequestModels(): void {
		$employee = (new Employee())->setFirstName('Lena')->setAdditionalProperty('customShirtSize', 'M');

		$this->assertEquals(
			(object) ['firstName' => 'Lena', 'customShirtSize' => 'M'],
			ObjectSerializer::sanitizeForSerialization($employee)
		);
	}

	public function testUnionTypedValuesAreReturnedAsIs(): void {
		$fields = ObjectSerializer::deserialize(
			json_decode('[{"id":4175,"name":"Accrual Level Start Date","type":"date"},{"id":"4340.4","name":"Sub","type":"text"}]'),
			'\BhrSdk\Model\Field1[]',
			[]
		);

		$this->assertIsArray($fields);
		$this->assertSame(4175, $fields[0]->getId());
		$this->assertSame('4340.4', $fields[1]->getId());
		$this->assertSame(
			'[{"id":4175,"name":"Accrual Level Start Date","type":"date"},{"id":"4340.4","name":"Sub","type":"text"}]',
			json_encode($fields)
		);
	}

	public function testAdditionalPropertyNeverOverridesNamedField(): void {
		$employee = (new Employee())->setFirstName('Lena')->setAdditionalProperty('firstName', 'Other');

		$this->assertEquals(
			(object) ['firstName' => 'Lena'],
			ObjectSerializer::sanitizeForSerialization($employee)
		);
	}
}
