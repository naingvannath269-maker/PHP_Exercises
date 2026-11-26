<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protected members</title>
</head>
<body>
    <?php
        class Parents {
            protected string $fatherFirstName;
            protected string $motherFirstName;
            protected string $fatherLastName;
            protected string $motherLastName;
            public function __construct(string $fatherFirstName, string $motherFirstName, string $fatherLastName, string $motherLastName    )
            {
                $this->fatherFirstName = $fatherFirstName;
                $this->motherFirstName = $motherFirstName;
                $this->fatherLastName = $fatherLastName;
                $this->motherLastName = $motherLastName;
            }

            public function getInfo(): string{
                return "Father Name: {$this->fatherFirstName} {$this->fatherLastName} | Mother Name: {$this->motherFirstName} {$this->motherLastName}";
            }
        }

        class Child extends Parents{
            protected string $childLastName;
            public function __construct(string $fatherFirstName, string $motherFirstName, string $fatherLastName, string $motherLastName, string $childLastName){
                parent::__construct($fatherFirstName, $motherFirstName, $fatherLastName, $motherLastName);
                $this->childLastName = $childLastName." " . $this->fatherLastName;
            }
        }
    ?>
</body>
</html>