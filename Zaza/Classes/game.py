from tkinter import *
from Classes.food import Food
from Classes.snake import Snake
import random

class Game:
    def __init__(self):
        # Initialize the main window
        self.window = Tk()
        self.window.title("Zaza Snake")

        # Game settings
        self.WIDTH = self.window.winfo_screenwidth()
        self.HEIGHT = self.window.winfo_screenheight()
        self.SPACE_SIZE = 20
        self.BODY_SIZE = 50
        self.SNAKE_COLOR = "#00FF00"
        self.FOOD_COLOR = "#FFFFFF"
        self.BACKGROUND_COLOR = "#000000"
        self.SPEED = 200
        self.SPEED_DECREASE = 5
        self.score = 0
        self.direction = 'down'

        # UI components
        self.label = Label(self.window, text=f"Score: {self.score}", font=('consolas', 50))
        self.label.pack()

        self.canvas = Canvas(self.window, bg=self.BACKGROUND_COLOR, height=self.HEIGHT, width=self.WIDTH)
        self.canvas.pack()

        # Bind keys for direction control
        self.window.bind('<Left>', lambda event: self.change_direction('left'))
        self.window.bind('<Right>', lambda event: self.change_direction('right'))
        self.window.bind('<Up>', lambda event: self.change_direction('up'))
        self.window.bind('<Down>', lambda event: self.change_direction('down'))
        self.window.bind('<a>', lambda event: self.change_direction('left'))
        self.window.bind('<d>', lambda event: self.change_direction('right'))
        self.window.bind('<w>', lambda event: self.change_direction('up'))
        self.window.bind('<s>', lambda event: self.change_direction('down'))

        # Initialize game objects
        self.snake = Snake(self.BODY_SIZE, self.canvas, self.SPACE_SIZE, self.SNAKE_COLOR)
        self.food = Food(self.WIDTH, self.HEIGHT, self.SPACE_SIZE, self.canvas, self.FOOD_COLOR)

        # Start the game
        self.next_turn()

        # Start the Tkinter main loop
        self.window.mainloop()

    def next_turn(self):
        x, y = self.snake.coordinates[0]

        if self.direction == "up":
            y -= self.SPACE_SIZE
        elif self.direction == "down":
            y += self.SPACE_SIZE
        elif self.direction == "left":
            x -= self.SPACE_SIZE
        elif self.direction == "right":
            x += self.SPACE_SIZE

        self.snake.coordinates.insert(0, (x, y))

        square = self.canvas.create_rectangle(
            x, y, x + self.SPACE_SIZE,
            y + self.SPACE_SIZE, fill=self.SNAKE_COLOR)

        self.snake.squares.insert(0, square)

        if x == self.food.coordinates[0] and y == self.food.coordinates[1]:
            self.canvas.delete("food")
            self.score += 1
            self.SPEED -= self.SPEED_DECREASE
            self.label.config(text="Score:{}".format(self.score))
            self.food = Food(WIDTH=self.WIDTH, HEIGHT=self.HEIGHT, SPACE_SIZE=self.SPACE_SIZE, canvas=self.canvas, Color=self.FOOD_COLOR)
        else:
            del self.snake.coordinates[-1]
            self.canvas.delete(self.snake.squares[-1])
            del self.snake.squares[-1]

        if self.check_collisions():
            self.game_over()
        else:
            self.window.after(self.SPEED, self.next_turn)

    def change_direction(self, new_direction):
        if new_direction == 'left' and self.direction != 'right':
            self.direction = new_direction
        elif new_direction == 'right' and self.direction != 'left':
            self.direction = new_direction
        elif new_direction == 'up' and self.direction != 'down':
            self.direction = new_direction
        elif new_direction == 'down' and self.direction != 'up':
            self.direction = new_direction

    def check_collisions(self):
        x, y = self.snake.coordinates[0]

        if x < 0 or x >= self.WIDTH or y < 0 or y >= self.HEIGHT:
            return True

        for body_part in self.snake.coordinates[1:]:
            if x == body_part[0] and y == body_part[1]:
                return True

        return False

    def game_over(self):
        self.canvas.delete("all")
        self.canvas.create_text(self.canvas.winfo_width()/2, self.canvas.winfo_height()/2, font=('consolas', 30), text="GAME OVER", fill="red", tag="gameover")

# To start the game
if __name__ == "__main__":
    Game()
