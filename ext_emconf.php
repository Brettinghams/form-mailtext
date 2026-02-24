<?php
$EM_CONF[$_EXTKEY] = [
	'title' => 'Form: Mailtexts via plugin',
	'description' => 'This extension enhances the Email finishers of EXT:form by a new field "Mail text" (message) that allows the editor to define the mail text within the form plugin in the backend.',
	'category' => 'system',
	'state' => 'stable',
	'author' => 'Philipp Kitzberger',
	'author_email' => 'typo3@kitze.net',
	'author_company' => '',
	'version' => '3.0.1',
	'constraints' => [
		'depends' => [
			'php' => '8.2.0-8.9.99',
			'typo3' => '13.4.0-14.4.99',
			'form' => '13.4.0-14.4.99',
		],
		'conflicts' => [],
		'suggests' => [],
	],
];
