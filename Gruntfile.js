module.exports = function (grunt) {
	"use strict";

	// Project configuration
	grunt.initConfig({
		pkg: grunt.file.readJSON("package.json"),

		addtextdomain: {
			options: {
				textdomain: "rich-snippets",
			},
			update_all_domains: {
				options: {
					updateDomains: true,
				},
				src: [
					"*.php",
					"**/*.php",
					"!.git/**/*",
					"!bin/**/*",
					"!vendor/**",
					"!node_modules/**/*",
					"!tests/**/*",
				],
			},
		},

		wp_readme_to_markdown: {
			your_target: {
				files: {
					"README.md": "readme.txt",
				},
			},
		},

		makepot: {
			target: {
				options: {
					domainPath: "/languages",
					exclude: [".git/*", ".claude/*", "bin/*", "node_modules/*", "tests/*"],
					mainFile: "index.php",
					potFilename: "all-in-one-schemaorg-rich-snippets.pot",
					potHeaders: {
						poedit: true,
						"x-poedit-keywordslist": true,
					},
					type: "wp-plugin",
					updateTimestamp: true,
				},
			},
		},

		compress: {
			main: {
				options: {
					archive: "all-in-one-schemaorg-rich-snippets.zip",
				},
				files: [
					{
						src: [
							"**/*",
							"!node_modules/**",
							"!tests/**",
							"!.git/**",
							"!vendor/**",
							"!bin/**",
							'!phpstan-baseline.neon',
                    		'!phpstan.neon',
                    		'!stubs-generator.php',
							"!docs/**",
							"!CLAUDE.md",
							"!.claude/**",
							"!*.zip",
						],
						// Files must sit inside a folder named after the plugin slug, or WordPress
						// installs the upload as a new plugin instead of updating the existing one.
						dest: "<%= pkg.name %>/",
					},
				],
			},
		},
	});

	grunt.loadNpmTasks("grunt-wp-i18n");
	grunt.loadNpmTasks("grunt-wp-readme-to-markdown");
	grunt.loadNpmTasks("grunt-contrib-compress");

	grunt.registerTask("i18n", ["addtextdomain", "makepot"]);
	grunt.registerTask("readme", ["wp_readme_to_markdown"]);
	grunt.registerTask("zip", ["compress"]); // Add this line to register the zip task

	grunt.util.linefeed = "\n";
};
